<?php

namespace Tests\Unit;

use App\Domain\RingkasanKeuangan;
use PHPUnit\Framework\TestCase;

class RingkasanKeuanganTest extends TestCase
{
    public function test_computes_profit_loss_and_balanced_sheet(): void
    {
        $txList = [
            ['nominal' => 24850000, 'jenis' => 'MASUK', 'nama_kategori' => 'Penjualan'],
            ['nominal' => 12450000, 'jenis' => 'KELUAR', 'nama_kategori' => 'Bahan Baku & Kemasan'],
        ];

        $r = new RingkasanKeuangan(periode: 'Bulan Ini');
        $r->hitungLabaRugi($txList);
        $neraca = $r->susunNeraca(0);

        $this->assertSame(24850000.0, $r->totalMasuk);
        $this->assertSame(12450000.0, $r->totalKeluar);
        $this->assertSame(12400000.0, $r->labaBersih);
        $this->assertSame('Laba', $r->getStatusLaba());
        $this->assertTrue($neraca['seimbang']);
        $this->assertSame($neraca['total_aset'], $neraca['total_kewajiban'] + $neraca['total_ekuitas']);
    }

    public function test_detects_loss_state_when_expense_exceeds_income(): void
    {
        $r = new RingkasanKeuangan();
        $r->hitungLabaRugi([
            ['nominal' => 100000, 'jenis' => 'MASUK', 'nama_kategori' => 'Penjualan'],
            ['nominal' => 300000, 'jenis' => 'KELUAR', 'nama_kategori' => 'Operasional'],
        ]);

        $this->assertSame(-200000.0, $r->labaBersih);
        $this->assertSame('Rugi', $r->getStatusLaba());
    }
}
