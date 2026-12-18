<?php

namespace App\Exports;

use App\Domain\RingkasanKeuangan;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class FinancialReportExport implements FromArray, ShouldAutoSize, WithTitle
{
    public function __construct(
        private User $user,
        private RingkasanKeuangan $ringkasan,
        private iterable $transactions
    ) {}

    public function title(): string
    {
        return 'Laporan Keuangan';
    }

    public function array(): array
    {
        $rows = [
            ['KASKU - LAPORAN KEUANGAN UMKM'],
            ['Nama Usaha', $this->user->nama_usaha],
            ['Periode', $this->ringkasan->periode],
            [],
            ['RINGKASAN LABA RUGI'],
            ['Total Pemasukan', $this->ringkasan->totalMasuk],
            ['Total Pengeluaran', $this->ringkasan->totalKeluar],
            ['Laba / Rugi Bersih (' . $this->ringkasan->getStatusLaba() . ')', $this->ringkasan->labaBersih],
            [],
            ['NERACA SEDERHANA'],
            ['Aset (Kas Usaha)', $this->ringkasan->neraca['aset_kas'] ?? 0],
            ['Kewajiban (Utang Usaha)', $this->ringkasan->neraca['kewajiban_utang'] ?? 0],
            ['Modal Awal', $this->ringkasan->neraca['modal_awal'] ?? 0],
            ['Akumulasi Laba Usaha', $this->ringkasan->neraca['akumulasi_laba'] ?? 0],
            ['Total Ekuitas', $this->ringkasan->neraca['total_ekuitas'] ?? 0],
            [],
            ['RIWAYAT TRANSAKSI'],
            ['Tanggal', 'Keterangan', 'Kategori', 'Tipe', 'Nominal (Rp)', 'Sumber'],
        ];

        foreach ($this->transactions as $tx) {
            $rows[] = [
                $tx->tanggal?->format('Y-m-d') ?? (string) $tx->tanggal,
                $tx->deskripsi ?? '-',
                $tx->category?->nama_kategori ?? '-',
                $tx->jenis === 'MASUK' ? 'Pemasukan' : 'Pengeluaran',
                (float) $tx->nominal,
                strtoupper((string) ($tx->sumber ?? 'web')),
            ];
        }

        return $rows;
    }
}
