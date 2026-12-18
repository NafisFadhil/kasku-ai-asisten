<?php

namespace App\Domain;

use DateTimeImmutable;

/**
 * Kelas domain PesanChat (DPPL §3.2.14 & SKPL §3.7).
 * Mengekstrak perintah dan data transaksi dari teks pesan chatbot berbasis regex/rule-based.
 */
class PesanChat
{
    public const TIPE_MASUK = 'MASUK';
    public const TIPE_KELUAR = 'KELUAR';
    public const TIPE_SALDO = 'SALDO';
    public const TIPE_RIWAYAT = 'RIWAYAT';
    public const TIPE_BATAL = 'BATAL';
    public const TIPE_LABA_RUGI = 'LABA_RUGI';
    public const TIPE_NERACA = 'NERACA';
    public const TIPE_BANTUAN = 'BANTUAN';
    public const TIPE_START = 'START';
    public const TIPE_HUBUNGKAN = 'HUBUNGKAN';
    public const TIPE_UNKNOWN = 'UNKNOWN';

    private string $chatId;
    private string $teksMentah;
    private string $tipeTransaksi = self::TIPE_UNKNOWN;
    private float $nominal = 0.0;
    private string $keterangan = '';
    private DateTimeImmutable $waktuKirim;
    private ?string $errorReason = null;
    private ?string $targetEmail = null;

    public function __construct(string $chatId, string $teksMentah, ?DateTimeImmutable $waktuKirim = null)
    {
        $this->chatId = trim($chatId);
        $this->teksMentah = trim($teksMentah);
        $this->waktuKirim = $waktuKirim ?? new DateTimeImmutable('now');
    }

    public function parseTeks(): bool
    {
        $text = preg_replace('/\s+/', ' ', trim($this->teksMentah)) ?? '';
        $this->tipeTransaksi = self::TIPE_UNKNOWN;
        $this->nominal = 0.0;
        $this->keterangan = '';
        $this->errorReason = null;
        $this->targetEmail = null;

        if ($text === '') {
            $this->errorReason = 'Pesan tidak boleh kosong.';
            return false;
        }

        if (preg_match('/^\/?start(?:\s.*)?$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_START;
            return true;
        }

        if (preg_match('/^\/?hubungkan\s+([^\s@]+@[^\s@]+\.[^\s@]+)$/i', $text, $m)) {
            $this->tipeTransaksi = self::TIPE_HUBUNGKAN;
            $this->targetEmail = strtolower(trim($m[1]));
            return true;
        }

        if (preg_match('/^\/?(bantuan|menu|help)$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_BANTUAN;
            return true;
        }

        if (preg_match('/^\/?(cek\s+)?saldo$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_SALDO;
            return true;
        }

        if (preg_match('/^\/?riwayat$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_RIWAYAT;
            return true;
        }

        if (preg_match('/^\/?batal(kan)?$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_BATAL;
            return true;
        }

        if (preg_match('/^\/?(laba\s*rugi|labarugi|profit|rugi)$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_LABA_RUGI;
            return true;
        }

        if (preg_match('/^\/?(neraca|balance\s*sheet)$/i', $text)) {
            $this->tipeTransaksi = self::TIPE_NERACA;
            return true;
        }

        if (preg_match('/^\/?(masuk|pemasukan|keluar|pengeluaran)(?:\s+(.+))?$/i', $text, $matches)) {
            $keyword = strtolower($matches[1]);
            $this->tipeTransaksi = in_array($keyword, ['masuk', 'pemasukan'], true)
                ? self::TIPE_MASUK
                : self::TIPE_KELUAR;

            $rest = trim($matches[2] ?? '');
            if ($rest === '') {
                $this->errorReason = 'Nominal dan keterangan belum diisi. Contoh: Masuk 350000 penjualan produk';
                return false;
            }

            if (! preg_match('/^(?:rp\.?\s*)?(-?[\d.,]+)\s*(rb|ribu|k|jt|juta)?(?:\s+(.+))?$/i', $rest, $numMatch)) {
                $this->errorReason = 'Nominal harus berupa angka positif. Contoh: Keluar 50000 beli kemasan';
                return false;
            }

            $rawNumber = $numMatch[1];
            $suffix = strtolower($numMatch[2] ?? '');
            $desc = trim($numMatch[3] ?? '');

            $parsedAmount = $this->parseNominal($rawNumber, $suffix);
            if ($parsedAmount <= 0) {
                $this->errorReason = 'Nominal transaksi harus lebih besar dari Rp0.';
                return false;
            }

            $this->nominal = $parsedAmount;
            $this->keterangan = $desc !== ''
                ? ucfirst($desc)
                : ($this->tipeTransaksi === self::TIPE_MASUK ? 'Pemasukan usaha' : 'Pengeluaran usaha');

            return true;
        }

        $this->errorReason = 'Format perintah tidak dikenali. Ketik "Bantuan" untuk melihat panduan.';
        return false;
    }

    public function validasiFormat(): bool
    {
        if (in_array($this->tipeTransaksi, [self::TIPE_MASUK, self::TIPE_KELUAR], true)) {
            return $this->nominal > 0 && $this->errorReason === null;
        }

        return $this->tipeTransaksi !== self::TIPE_UNKNOWN && $this->errorReason === null;
    }

    public function isHelpCommand(): bool
    {
        return in_array($this->tipeTransaksi, [self::TIPE_BANTUAN, self::TIPE_START], true);
    }

    public function isTransactionCommand(): bool
    {
        return in_array($this->tipeTransaksi, [self::TIPE_MASUK, self::TIPE_KELUAR], true);
    }

    private function parseNominal(string $rawNumber, string $suffix): float
    {
        if (str_starts_with($rawNumber, '-')) {
            return -1.0;
        }

        // Hapus pemisah ribuan titik/koma (format Indonesia: 350.000 atau 350,000)
        $clean = preg_replace('/[.,](?=\d{3}(?:[.,]|$))/', '', $rawNumber) ?? $rawNumber;
        $clean = str_replace(',', '.', $clean);

        if (! is_numeric($clean)) {
            return 0.0;
        }

        $amount = (float) $clean;
        return match ($suffix) {
            'rb', 'ribu', 'k' => $amount * 1000,
            'jt', 'juta' => $amount * 1000000,
            default => $amount,
        };
    }

    public function getChatId(): string
    {
        return $this->chatId;
    }

    public function getTeksMentah(): string
    {
        return $this->teksMentah;
    }

    public function getTipeTransaksi(): string
    {
        return $this->tipeTransaksi;
    }

    public function getNominal(): float
    {
        return $this->nominal;
    }

    public function getKeterangan(): string
    {
        return $this->keterangan;
    }

    public function getWaktuKirim(): DateTimeImmutable
    {
        return $this->waktuKirim;
    }

    public function getErrorReason(): ?string
    {
        return $this->errorReason;
    }

    public function getTargetEmail(): ?string
    {
        return $this->targetEmail;
    }
}
