<?php

namespace App\Services;

use App\Domain\PesanChat;
use App\Models\Transaction;
use App\Repositories\CategoryRepository;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransactionService
{
    public function __construct(
        private TransactionRepository $txRepo,
        private CategoryRepository $categoryRepo
    ) {}

    public function previewFromChat(int $workspaceUserId, PesanChat $pesan): array
    {
        if (! $pesan->validasiFormat() || ! $pesan->isTransactionCommand()) {
            throw new InvalidArgumentException($pesan->getErrorReason() ?? 'Format pesan transaksi tidak valid.');
        }

        $jenis = $pesan->getTipeTransaksi();
        $category = $this->categoryRepo->findOrDefault($workspaceUserId, $pesan->getKeterangan(), $jenis);
        $now = Carbon::now('Asia/Jakarta');

        return [
            'raw_text' => $pesan->getTeksMentah(),
            'jenis' => $jenis,
            'jenis_label' => $jenis === 'MASUK' ? 'Pemasukan' : 'Pengeluaran',
            'badge_label' => $jenis === 'MASUK' ? 'Income' : 'Expense',
            'nominal' => $pesan->getNominal(),
            'nominal_formatted' => 'Rp' . number_format($pesan->getNominal(), 0, ',', '.'),
            'keterangan' => $pesan->getKeterangan(),
            'id_kategori' => $category->id_kategori,
            'nama_kategori' => $category->nama_kategori,
            'tanggal' => $now->toDateString(),
            'tanggal_formatted' => $now->locale('id')->translatedFormat('d M Y'),
        ];
    }

    public function recordFromChat(int $workspaceUserId, PesanChat $pesan, string $sumber = 'web_chat'): Transaction
    {
        if (! $pesan->validasiFormat() || ! $pesan->isTransactionCommand()) {
            throw new InvalidArgumentException($pesan->getErrorReason() ?? 'Format pesan transaksi tidak valid.');
        }

        $jenis = $pesan->getTipeTransaksi();
        $category = $this->categoryRepo->findOrDefault($workspaceUserId, $pesan->getKeterangan(), $jenis);

        $tx = new Transaction([
            'id_user' => $workspaceUserId,
            'id_kategori' => $category->id_kategori,
            'tanggal' => Carbon::now('Asia/Jakarta')->toDateString(),
            'jenis' => $jenis,
            'nominal' => $pesan->getNominal(),
            'deskripsi' => $pesan->getKeterangan(),
            'sumber' => $sumber,
        ]);

        $this->txRepo->insert($tx);
        $tx->load('category');

        return $tx;
    }

    public function recordFromWeb(int $workspaceUserId, array $data): Transaction
    {
        $nominal = (float) ($data['nominal'] ?? 0);
        $jenis = strtoupper(trim((string) ($data['jenis'] ?? '')));

        if ($nominal <= 0 || ! in_array($jenis, ['MASUK', 'KELUAR'], true)) {
            throw new InvalidArgumentException('Nominal harus lebih besar dari nol dan jenis transaksi harus valid.');
        }

        $categoryId = (int) ($data['id_kategori'] ?? 0);
        $category = $this->categoryRepo->findByIdAndUser($categoryId, $workspaceUserId);

        if ($category === null) {
            throw new InvalidArgumentException('Kategori tidak ditemukan atau bukan milik ruang usaha Anda.');
        }

        $tx = new Transaction([
            'id_user' => $workspaceUserId,
            'id_kategori' => $category->id_kategori,
            'tanggal' => $data['tanggal'] ?? Carbon::now('Asia/Jakarta')->toDateString(),
            'jenis' => $jenis,
            'nominal' => $nominal,
            'deskripsi' => trim((string) ($data['deskripsi'] ?? '')) ?: $category->nama_kategori,
            'sumber' => $data['sumber'] ?? 'web',
        ]);

        $this->txRepo->insert($tx);
        $tx->load('category');

        return $tx;
    }

    public function getTransactionHistory(int $workspaceUserId, array $filter = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->txRepo->getByUserAndPeriode($workspaceUserId, $filter, $perPage);
    }

    public function cancelLastTransaction(int $workspaceUserId): ?Transaction
    {
        return DB::transaction(function () use ($workspaceUserId) {
            $last = $this->txRepo->findLastByUser($workspaceUserId);
            if ($last === null) {
                return null;
            }

            $deleted = $this->txRepo->deleteById($last->id_transaksi);
            return $deleted ? $last : null;
        });
    }

    public function deleteTransactionById(int $id, int $workspaceUserId): bool
    {
        $tx = $this->txRepo->findByIdAndUser($id, $workspaceUserId);
        if ($tx === null) {
            throw new InvalidArgumentException('Transaksi tidak ditemukan pada ruang usaha Anda.');
        }

        return $this->txRepo->deleteById($id);
    }

    public function getCurrentBalance(int $workspaceUserId, ?Carbon $start = null, ?Carbon $end = null): float
    {
        if ($start !== null && $end !== null) {
            $masuk = $this->txRepo->sumByTipeAndPeriode($workspaceUserId, 'MASUK', $start, $end);
            $keluar = $this->txRepo->sumByTipeAndPeriode($workspaceUserId, 'KELUAR', $start, $end);
            return $masuk - $keluar;
        }

        $masuk = $this->txRepo->sumByTipe($workspaceUserId, 'MASUK');
        $keluar = $this->txRepo->sumByTipe($workspaceUserId, 'KELUAR');
        return $masuk - $keluar;
    }
}
