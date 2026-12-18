<?php

namespace App\Services;

use App\Domain\PesanChat;
use App\Models\ChatMessage;
use App\Models\User;
use App\Repositories\TransactionRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Throwable;

class TelegramBotService
{
    public function __construct(
        private AuthService $authService,
        private TransactionService $txService,
        private ReportService $reportService,
        private UserRepository $userRepo,
        private TransactionRepository $txRepo,
    ) {}

    public function isConfigured(): bool
    {
        return trim((string) config('telegram.bot_token', '')) !== '';
    }

    public function handleWebhookUpdate(array $update): array
    {
        $message = $update['message'] ?? $update['edited_message'] ?? null;
        if (! $message || empty($message['chat']['id'])) {
            return ['ok' => true, 'ignored' => true];
        }

        $chatId = (string) $message['chat']['id'];
        $text = trim((string) ($message['text'] ?? ''));
        if ($text === '') {
            $reply = "Maaf, Kasku saat ini hanya memproses pesan teks.\nKetik *Bantuan* untuk melihat daftar perintah.";
            $this->sendMessage($chatId, $reply);
            return ['ok' => true, 'reply' => $reply];
        }

        $result = $this->processMessage($chatId, $text, 'telegram');
        $this->sendMessage($chatId, $result['reply'], $result['keyboard'] ?? []);

        return $result;
    }

    public function processMessage(
        string $chatId,
        string $text,
        string $channel = 'telegram',
        ?User $authenticatedWebUser = null
    ): array {
        $pesan = new PesanChat($chatId, $text);
        $parsed = $pesan->parseTeks();

        // 1. Cek perintah /hubungkan <email> agar pengguna Telegram bisa menautkan akun dengan mudah
        if ($pesan->getTipeTransaksi() === PesanChat::TIPE_HUBUNGKAN) {
            return $this->handleHubungkan($chatId, (string) $pesan->getTargetEmail(), $channel);
        }

        // 2. Verifikasi akun
        $user = $authenticatedWebUser;
        if ($user === null) {
            $auth = $this->authService->verifyByChatId($chatId);
            if (! $auth->isAuthorized()) {
                return [
                    'ok' => false,
                    'reply' => $auth->getMessage(),
                    'meta' => ['type' => 'auth_error'],
                    'keyboard' => [],
                ];
            }
            $user = $auth->getUser();
        }

        $workspaceId = $user->getWorkspaceUserId();

        // Simpan pesan pengguna ke riwayat chat
        $this->storeChatMessage($workspaceId, 'user', $channel, $text);

        // 3. Tangani perintah /start atau Bantuan / Menu (F-06)
        if ($pesan->isHelpCommand()) {
            $reply = $this->buildHelpText($user);
            $meta = ['type' => 'help'];
            $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

            return [
                'ok' => true,
                'reply' => $reply,
                'meta' => $meta,
                'keyboard' => $this->buildQuickKeyboard($user->peran_akses),
            ];
        }

        // 4. Tangani format tidak valid / tidak dikenali
        if (! $parsed || ! $pesan->validasiFormat()) {
            $reply = ($pesan->getErrorReason() ?? 'Format pesan tidak dikenali.')
                . "\n\nContoh format:\n• Masuk 350000 penjualan produk\n• Keluar 50000 beli kemasan\nKetik Bantuan untuk panduan lengkap.";
            $meta = ['type' => 'validation_error'];
            $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

            return [
                'ok' => false,
                'reply' => $reply,
                'meta' => $meta,
                'keyboard' => $this->buildQuickKeyboard($user->peran_akses),
            ];
        }

        // 5. Dispatcher berdasarkan tipe perintah
        $now = Carbon::now('Asia/Jakarta');
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        switch ($pesan->getTipeTransaksi()) {
            case PesanChat::TIPE_MASUK:
            case PesanChat::TIPE_KELUAR:
                if (! $this->authService->checkRoleAccess($user, 'record_transaction')) {
                    $reply = "Maaf, peran {$user->role_label} hanya memiliki akses lihat laporan dan tidak dapat mencatat transaksi.";
                    $meta = ['type' => 'forbidden'];
                    $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);
                    return ['ok' => false, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];
                }

                $tx = $this->txService->recordFromChat($workspaceId, $pesan, $channel);
                $saldoBulan = $this->txService->getCurrentBalance($workspaceId, $monthStart, $monthEnd);
                $jenisLabel = $tx->jenis === 'MASUK' ? 'Pemasukan' : 'Pengeluaran';
                $formattedNom = $this->formatRupiah($tx->nominal);
                $formattedSaldo = $this->formatRupiah($saldoBulan);
                $tglLabel = Carbon::parse($tx->tanggal)->locale('id')->translatedFormat('d M Y');

                $reply = "{$jenisLabel} {$formattedNom} tercatat.\n{$tx->deskripsi} · {$tglLabel}\nSaldo kas bulan ini: {$formattedSaldo}";
                $meta = [
                    'type' => 'transaction_recorded',
                    'transaction_id' => $tx->id_transaksi,
                    'jenis' => $tx->jenis,
                    'nominal' => $tx->nominal,
                    'deskripsi' => $tx->deskripsi,
                    'kategori' => $tx->category?->nama_kategori,
                    'tanggal' => $tglLabel,
                    'saldo' => $saldoBulan,
                ];
                $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

                return [
                    'ok' => true,
                    'reply' => $reply,
                    'meta' => $meta,
                    'keyboard' => $this->buildQuickKeyboard($user->peran_akses),
                ];

            case PesanChat::TIPE_SALDO:
                $masuk = $this->txRepo->sumByTipeAndPeriode($workspaceId, 'MASUK', $monthStart, $monthEnd);
                $keluar = $this->txRepo->sumByTipeAndPeriode($workspaceId, 'KELUAR', $monthStart, $monthEnd);
                $saldo = $masuk - $keluar;
                $periodeNama = $now->locale('id')->translatedFormat('F Y');

                $reply = "Ringkasan Kas {$user->nama_usaha} ({$periodeNama}):\n"
                    . "• Total Pemasukan: {$this->formatRupiah($masuk)}\n"
                    . "• Total Pengeluaran: {$this->formatRupiah($keluar)}\n"
                    . "• Saldo Kas Tersedia: {$this->formatRupiah($saldo)}";
                $meta = ['type' => 'balance_summary', 'saldo' => $saldo, 'masuk' => $masuk, 'keluar' => $keluar];
                $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

                return ['ok' => true, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];

            case PesanChat::TIPE_RIWAYAT:
                $recent = $this->txService->getTransactionHistory($workspaceId, [], 5);
                if ($recent->isEmpty()) {
                    $reply = 'Belum ada transaksi yang tercatat pada ruang usaha Anda.';
                } else {
                    $lines = ["5 Transaksi Terakhir ({$user->nama_usaha}):"];
                    foreach ($recent as $idx => $item) {
                        $sign = $item->jenis === 'MASUK' ? '+' : '-';
                        $tgl = Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d M');
                        $lines[] = ($idx + 1) . ". [{$tgl}] {$item->deskripsi} ({$sign}{$this->formatRupiah($item->nominal)})";
                    }
                    $reply = implode("\n", $lines);
                }
                $meta = ['type' => 'history_list'];
                $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

                return ['ok' => true, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];

            case PesanChat::TIPE_BATAL:
                if (! $this->authService->checkRoleAccess($user, 'cancel_transaction')) {
                    $reply = "Akses ditolak: Hanya Pemilik UMKM yang berwenang membatalkan transaksi terakhir.";
                    $meta = ['type' => 'forbidden'];
                    $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);
                    return ['ok' => false, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];
                }

                $deleted = $this->txService->cancelLastTransaction($workspaceId);
                if ($deleted === null) {
                    $reply = 'Tidak ada transaksi yang dapat dibatalkan.';
                    $meta = ['type' => 'info'];
                } else {
                    $saldo = $this->txService->getCurrentBalance($workspaceId, $monthStart, $monthEnd);
                    $jenisLabel = $deleted->jenis === 'MASUK' ? 'Pemasukan' : 'Pengeluaran';
                    $reply = "Transaksi terakhir dibatalkan:\n{$jenisLabel} {$this->formatRupiah($deleted->nominal)} ({$deleted->deskripsi}).\nSaldo kas terkini: {$this->formatRupiah($saldo)}";
                    $meta = ['type' => 'transaction_cancelled', 'saldo' => $saldo];
                }
                $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

                return ['ok' => true, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];

            case PesanChat::TIPE_LABA_RUGI:
                $lr = $this->reportService->generateLabaRugi($user, $monthStart, $monthEnd);
                $reply = "Laporan Laba Rugi ({$lr->periode}):\n"
                    . "• Total Pendapatan: {$this->formatRupiah($lr->totalMasuk)}\n"
                    . "• Total Beban Usaha: {$this->formatRupiah($lr->totalKeluar)}\n"
                    . "• Laba Bersih ({$lr->getStatusLaba()}): {$this->formatRupiah($lr->labaBersih)}";
                $meta = ['type' => 'profit_loss'];
                $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

                return ['ok' => true, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];

            case PesanChat::TIPE_NERACA:
                $neraca = $this->reportService->generateNeraca($user, $monthStart, $monthEnd);
                $n = $neraca->neraca;
                $reply = "Neraca Sederhana ({$neraca->periode}):\n"
                    . "• Aset (Kas Usaha): {$this->formatRupiah($n['aset_kas'])}\n"
                    . "• Kewajiban (Utang): {$this->formatRupiah($n['kewajiban_utang'])}\n"
                    . "• Ekuitas (Modal + Laba): {$this->formatRupiah($n['total_ekuitas'])}\n"
                    . "Status: Neraca seimbang";
                $meta = ['type' => 'balance_sheet'];
                $this->storeChatMessage($workspaceId, 'bot', $channel, $reply, $meta);

                return ['ok' => true, 'reply' => $reply, 'meta' => $meta, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];
        }

        $fallback = 'Perintah tidak dikenali. Ketik Bantuan untuk melihat daftar format.';
        $this->storeChatMessage($workspaceId, 'bot', $channel, $fallback);

        return ['ok' => false, 'reply' => $fallback, 'keyboard' => $this->buildQuickKeyboard($user->peran_akses)];
    }

    public function sendMessage(string $chatId, string $text, array $replyMarkup = []): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'skipped' => true, 'reason' => 'TELEGRAM_BOT_TOKEN belum diisi'];
        }

        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
        ];

        if (! empty($replyMarkup)) {
            $payload['reply_markup'] = json_encode($replyMarkup);
        }

        try {
            $response = Http::timeout(10)->post($this->apiUrl('sendMessage'), $payload);
            return $response->json() ?? ['ok' => $response->successful()];
        } catch (Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function setWebhook(string $url, ?string $secret = null): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'description' => 'TELEGRAM_BOT_TOKEN belum diisi di .env'];
        }

        $payload = ['url' => $url];
        if (! empty($secret)) {
            $payload['secret_token'] = $secret;
        }

        return Http::timeout(10)->post($this->apiUrl('setWebhook'), $payload)->json() ?? ['ok' => false];
    }

    public function deleteWebhook(): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'description' => 'TELEGRAM_BOT_TOKEN belum diisi di .env'];
        }

        return Http::timeout(10)->post($this->apiUrl('deleteWebhook'))->json() ?? ['ok' => false];
    }

    public function getUpdates(int $offset = 0, int $timeout = 20): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'result' => []];
        }

        return Http::timeout($timeout + 5)->get($this->apiUrl('getUpdates'), [
            'offset' => $offset,
            'timeout' => $timeout,
        ])->json() ?? ['ok' => false, 'result' => []];
    }

    public function buildQuickKeyboard(string $role): array
    {
        $rows = [
            [['text' => 'Cek saldo'], ['text' => 'Riwayat']],
            [['text' => 'Laba rugi'], ['text' => 'Neraca']],
        ];

        if ($role === 'pemilik_umkm') {
            $rows[] = [['text' => 'Batal'], ['text' => 'Bantuan']];
        } else {
            $rows[] = [['text' => 'Bantuan']];
        }

        return [
            'keyboard' => $rows,
            'resize_keyboard' => true,
        ];
    }

    private function handleHubungkan(string $chatId, string $email, string $channel): array
    {
        $user = $this->userRepo->findByEmail($email);
        if ($user === null) {
            return [
                'ok' => false,
                'reply' => "Email {$email} tidak ditemukan. Gunakan email akun Kasku Anda (contoh: pemilik@tokosejahtera.id).",
                'keyboard' => [],
            ];
        }

        $user->chat_id = $chatId;
        $this->userRepo->save($user);

        $reply = "Berhasil! Telegram Anda kini terhubung ke {$user->nama_usaha} sebagai {$user->nama} ({$user->role_label}).\n\n"
            . $this->buildHelpText($user);

        $this->storeChatMessage($user->getWorkspaceUserId(), 'bot', $channel, $reply, ['type' => 'linked']);

        return [
            'ok' => true,
            'reply' => $reply,
            'meta' => ['type' => 'linked'],
            'keyboard' => $this->buildQuickKeyboard($user->peran_akses),
        ];
    }

    private function buildHelpText(User $user): string
    {
        return "Halo {$user->nama}! Asisten Kasku ({$user->nama_usaha}) siap membantu.\n\n"
            . "Format Perintah:\n"
            . "• Masuk <nominal> <keterangan>\n  Contoh: Masuk 350000 penjualan produk\n"
            . "• Keluar <nominal> <keterangan>\n  Contoh: Keluar 50000 beli kemasan\n"
            . "• Cek saldo — Lihat saldo kas terkini\n"
            . "• Riwayat — Lihat 5 transaksi terakhir\n"
            . "• Laba rugi — Ringkasan laba/rugi bulan ini\n"
            . "• Neraca — Posisi aset & ekuitas\n"
            . "• Batal — Batalkan transaksi terakhir (Pemilik)\n"
            . "• Bantuan — Tampilkan panduan ini";
    }

    private function storeChatMessage(int $workspaceId, string $sender, string $channel, string $message, ?array $meta = null): void
    {
        ChatMessage::create([
            'id_user' => $workspaceId,
            'sender' => $sender,
            'channel' => $channel,
            'message' => $message,
            'meta' => $meta,
        ]);
    }

    private function apiUrl(string $method): string
    {
        $base = rtrim((string) config('telegram.api_base_url', 'https://api.telegram.org'), '/');
        $token = trim((string) config('telegram.bot_token', ''));

        return "{$base}/bot{$token}/{$method}";
    }

    private function formatRupiah(float $amount): string
    {
        $prefix = $amount < 0 ? '-Rp' : 'Rp';
        return $prefix . number_format(abs($amount), 0, ',', '.');
    }
}
