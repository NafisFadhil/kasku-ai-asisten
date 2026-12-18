<?php

namespace Tests\Unit;

use App\Domain\PesanChat;
use PHPUnit\Framework\TestCase;

class PesanChatTest extends TestCase
{
    public function test_parses_pemasukan_and_pengeluaran_formats(): void
    {
        $p1 = new PesanChat('100', 'Masuk 350000 penjualan produk');
        $this->assertTrue($p1->parseTeks());
        $this->assertTrue($p1->validasiFormat());
        $this->assertSame(PesanChat::TIPE_MASUK, $p1->getTipeTransaksi());
        $this->assertSame(350000.0, $p1->getNominal());
        $this->assertSame('Penjualan produk', $p1->getKeterangan());

        $p2 = new PesanChat('100', 'Keluar Rp50.000 beli kemasan');
        $this->assertTrue($p2->parseTeks());
        $this->assertTrue($p2->validasiFormat());
        $this->assertSame(PesanChat::TIPE_KELUAR, $p2->getTipeTransaksi());
        $this->assertSame(50000.0, $p2->getNominal());
        $this->assertSame('Beli kemasan', $p2->getKeterangan());

        $p3 = new PesanChat('100', 'Keluar 25rb ongkir kurir');
        $this->assertTrue($p3->parseTeks());
        $this->assertSame(25000.0, $p3->getNominal());
    }

    public function test_parses_bot_commands_and_rejects_invalid_inputs(): void
    {
        foreach ([
            'Cek saldo' => PesanChat::TIPE_SALDO,
            'Riwayat' => PesanChat::TIPE_RIWAYAT,
            'Batal' => PesanChat::TIPE_BATAL,
            'Laba rugi' => PesanChat::TIPE_LABA_RUGI,
            'Neraca' => PesanChat::TIPE_NERACA,
            'Bantuan' => PesanChat::TIPE_BANTUAN,
            '/start' => PesanChat::TIPE_START,
        ] as $input => $expected) {
            $p = new PesanChat('100', $input);
            $this->assertTrue($p->parseTeks(), "Failed parsing {$input}");
            $this->assertSame($expected, $p->getTipeTransaksi());
        }

        $bad1 = new PesanChat('100', 'Keluar -50000 salah');
        $this->assertFalse($bad1->parseTeks());
        $this->assertFalse($bad1->validasiFormat());

        $bad2 = new PesanChat('100', 'Masuk abc jualan');
        $this->assertFalse($bad2->parseTeks());

        $bad3 = new PesanChat('100', 'Halo apa kabar');
        $this->assertFalse($bad3->parseTeks());
    }
}
