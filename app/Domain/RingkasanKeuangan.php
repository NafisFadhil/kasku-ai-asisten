<?php

namespace App\Domain;

/**
 * Kelas domain RingkasanKeuangan (DPPL §3.2.15).
 * Menyimpan hasil agregasi kas, Laba Rugi, Neraca sederhana, dan dataset grafik.
 */
class RingkasanKeuangan
{
    public function __construct(
        public float $totalMasuk = 0.0,
        public float $totalKeluar = 0.0,
        public float $saldoAkhir = 0.0,
        public float $labaBersih = 0.0,
        public string $periode = '',
        public array $trenBulanan = [],
        public float $incomeGrowthPercent = 0.0,
        public float $expenseGrowthPercent = 0.0,
        public array $rincianPendapatan = [],
        public array $rincianBeban = [],
        public array $neraca = [],
        public int $jumlahTransaksi = 0,
    ) {}

    public function hitungLabaRugi(iterable $txList): void
    {
        $masuk = 0.0;
        $keluar = 0.0;
        $pendapatanByCat = [];
        $bebanByCat = [];
        $count = 0;

        foreach ($txList as $tx) {
            $count++;
            $nominal = (float) ($tx->nominal ?? $tx['nominal'] ?? 0);
            $jenis = strtoupper((string) ($tx->jenis ?? $tx['jenis'] ?? ''));
            $catName = (string) ($tx->category->nama_kategori ?? $tx['nama_kategori'] ?? ($jenis === 'MASUK' ? 'Penjualan' : 'Operasional'));

            if ($jenis === 'MASUK') {
                $masuk += $nominal;
                $pendapatanByCat[$catName] = ($pendapatanByCat[$catName] ?? 0.0) + $nominal;
            } elseif ($jenis === 'KELUAR') {
                $keluar += $nominal;
                $bebanByCat[$catName] = ($bebanByCat[$catName] ?? 0.0) + $nominal;
            }
        }

        $this->totalMasuk = $masuk;
        $this->totalKeluar = $keluar;
        $this->saldoAkhir = $masuk - $keluar;
        $this->labaBersih = $masuk - $keluar;
        $this->jumlahTransaksi = $count;
        $this->rincianPendapatan = $pendapatanByCat;
        $this->rincianBeban = $bebanByCat;
    }

    public function susunNeraca(float $modalAwal = 0.0): array
    {
        $kasUsaha = $modalAwal + $this->saldoAkhir;
        $utangUsaha = 0.0;
        $akumulasiLaba = $this->labaBersih;
        $totalEkuitas = $modalAwal + $akumulasiLaba;

        $this->neraca = [
            'aset_kas' => $kasUsaha,
            'total_aset' => $kasUsaha,
            'kewajiban_utang' => $utangUsaha,
            'total_kewajiban' => $utangUsaha,
            'modal_awal' => $modalAwal,
            'akumulasi_laba' => $akumulasiLaba,
            'total_ekuitas' => $totalEkuitas,
            'seimbang' => abs($kasUsaha - ($utangUsaha + $totalEkuitas)) < 0.01,
        ];

        return $this->neraca;
    }

    public function getStatusLaba(): string
    {
        if ($this->labaBersih > 0) {
            return 'Laba';
        }
        if ($this->labaBersih < 0) {
            return 'Rugi';
        }

        return 'Impas';
    }

    public function toArray(): array
    {
        return [
            'total_masuk' => $this->totalMasuk,
            'total_keluar' => $this->totalKeluar,
            'saldo_akhir' => $this->saldoAkhir,
            'laba_bersih' => $this->labaBersih,
            'status_laba' => $this->getStatusLaba(),
            'periode' => $this->periode,
            'jumlah_transaksi' => $this->jumlahTransaksi,
            'income_growth_percent' => $this->incomeGrowthPercent,
            'expense_growth_percent' => $this->expenseGrowthPercent,
            'tren_bulanan' => $this->trenBulanan,
            'rincian_pendapatan' => $this->rincianPendapatan,
            'rincian_beban' => $this->rincianBeban,
            'neraca' => $this->neraca,
        ];
    }
}
