<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoKaskuSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');
        $passwordHash = Hash::make('password123');

        // 1. Akun Demo Toko Sejahtera (3 Peran sesuai SKPL Tabel 2)
        $ownerId = DB::table('users')->insertGetId([
            'workspace_owner_id' => null,
            'chat_id' => '100100100',
            'nama' => 'Budi Santoso',
            'email' => 'pemilik@tokosejahtera.id',
            'password_hash' => $passwordHash,
            'nama_usaha' => 'Toko Sejahtera',
            'nama_pemilik' => 'Budi Santoso',
            'peran_akses' => 'pemilik_umkm',
            'modal_awal' => 0,
            'is_active' => true,
            'created_at' => $now->copy()->subMonths(6),
            'updated_at' => $now,
        ]);

        DB::table('users')->insert([
            [
                'workspace_owner_id' => $ownerId,
                'chat_id' => '100100101',
                'nama' => 'Siti Rahma',
                'email' => 'staf@tokosejahtera.id',
                'password_hash' => $passwordHash,
                'nama_usaha' => 'Toko Sejahtera',
                'nama_pemilik' => 'Budi Santoso',
                'peran_akses' => 'staf_keuangan',
                'modal_awal' => 0,
                'is_active' => true,
                'created_at' => $now->copy()->subMonths(5),
                'updated_at' => $now,
            ],
            [
                'workspace_owner_id' => $ownerId,
                'chat_id' => '100100102',
                'nama' => 'Rina Wijaya',
                'email' => 'konsultan@tokosejahtera.id',
                'password_hash' => $passwordHash,
                'nama_usaha' => 'Toko Sejahtera',
                'nama_pemilik' => 'Budi Santoso',
                'peran_akses' => 'konsultan_umkm',
                'modal_awal' => 0,
                'is_active' => true,
                'created_at' => $now->copy()->subMonths(4),
                'updated_at' => $now,
            ],
        ]);

        // 2. Kategori Default Toko Sejahtera (DPPL UC-02)
        $catIds = [];
        $categories = [
            ['nama_kategori' => 'Penjualan', 'jenis' => 'MASUK'],
            ['nama_kategori' => 'Penjualan Online', 'jenis' => 'MASUK'],
            ['nama_kategori' => 'Pendapatan Lainnya', 'jenis' => 'MASUK'],
            ['nama_kategori' => 'Bahan Baku & Kemasan', 'jenis' => 'KELUAR'],
            ['nama_kategori' => 'Sewa Tempat Usaha', 'jenis' => 'KELUAR'],
            ['nama_kategori' => 'Listrik & Air', 'jenis' => 'KELUAR'],
            ['nama_kategori' => 'Operasional', 'jenis' => 'KELUAR'],
        ];

        foreach ($categories as $cat) {
            $key = $cat['jenis'] . ':' . $cat['nama_kategori'];
            $catIds[$key] = DB::table('categories')->insertGetId([
                'id_user' => $ownerId,
                'nama_kategori' => $cat['nama_kategori'],
                'jenis' => $cat['jenis'],
                'created_at' => $now->copy()->subMonths(6),
                'updated_at' => $now,
            ]);
        }

        // 3. Data 5 Bulan Sebelumnya (M-5 s.d. M-1) untuk Grafik Tren 6 Bulan & Perbandingan MoM
        // Total M-1: Income 22.030.000, Expense 13.000.000 -> M0 (24.850.000 / 12.450.000) = +12.8% / -4.2%
        // Catatan: agar Saldo Kas keseluruhan di akhir M0 tetap Rp12.400.000 atau konsisten,
        // bulan M-5..M-1 dibuat seimbang per bulan (atau selisihnya kecil) sementara M0 persis Rp24.850.000 - Rp12.450.000 = Rp12.400.000.
        $pastMonths = [
            ['offset' => 5, 'masuk' => 16500000, 'keluar' => 10200000],
            ['offset' => 4, 'masuk' => 19800000, 'keluar' => 11800000],
            ['offset' => 3, 'masuk' => 18400000, 'keluar' => 10600000],
            ['offset' => 2, 'masuk' => 21100000, 'keluar' => 12100000],
            ['offset' => 1, 'masuk' => 22030000, 'keluar' => 13000000],
        ];

        $rows = [];
        foreach ($pastMonths as $m) {
            $monthDate = $now->copy()->subMonthsNoOverflow($m['offset'])->startOfMonth();
            $rows[] = [
                'id_user' => $ownerId,
                'id_kategori' => $catIds['MASUK:Penjualan'],
                'tanggal' => $monthDate->copy()->addDays(9)->toDateString(),
                'jenis' => 'MASUK',
                'nominal' => $m['masuk'],
                'deskripsi' => 'Rekap penjualan bulan ' . $monthDate->translatedFormat('F Y'),
                'sumber' => 'web',
                'created_at' => $monthDate->copy()->addDays(9)->setTime(17, 0),
                'updated_at' => $monthDate->copy()->addDays(9)->setTime(17, 0),
            ];
            $rows[] = [
                'id_user' => $ownerId,
                'id_kategori' => $catIds['KELUAR:Bahan Baku & Kemasan'],
                'tanggal' => $monthDate->copy()->addDays(14)->toDateString(),
                'jenis' => 'KELUAR',
                'nominal' => $m['keluar'],
                'deskripsi' => 'Rekap operasional & bahan baku ' . $monthDate->translatedFormat('F Y'),
                'sumber' => 'web',
                'created_at' => $monthDate->copy()->addDays(14)->setTime(18, 0),
                'updated_at' => $monthDate->copy()->addDays(14)->setTime(18, 0),
            ];
        }

        // 4. Data Bulan Berjalan (M0) - Persis Angka Mockup:
        // Total Income: Rp24.850.000 | Total Expense: Rp12.450.000 | Balance/Net Profit: Rp12.400.000
        $monthStart = $now->copy()->startOfMonth();
        $day0 = $now->copy();
        $day1 = $now->copy()->subDay()->max($monthStart);
        $day2 = $now->copy()->subDays(2)->max($monthStart);
        $day3 = $now->copy()->subDays(3)->max($monthStart);

        // Transaksi historis awal bulan M0 (untuk menggenapkan kategori Laba Rugi)
        $m0Bulk = [
            // Pemasukan awal bulan: 22.550.000 (+ 2.300.000 transaksi terbaru = 24.850.000)
            [
                'id_kategori' => $catIds['MASUK:Penjualan'],
                'tanggal' => $monthStart->toDateString(),
                'jenis' => 'MASUK',
                'nominal' => 14550000,
                'deskripsi' => 'Penjualan produk toko minggu 1–2',
                'sumber' => 'web',
                'created_at' => $monthStart->copy()->setTime(10, 0),
            ],
            [
                'id_kategori' => $catIds['MASUK:Penjualan Online'],
                'tanggal' => $monthStart->copy()->addDays(min(4, $now->day - 1))->toDateString(),
                'jenis' => 'MASUK',
                'nominal' => 8000000,
                'deskripsi' => 'Penjualan marketplace & WhatsApp',
                'sumber' => 'telegram',
                'created_at' => $monthStart->copy()->addDays(min(4, $now->day - 1))->setTime(11, 0),
            ],
            // Pengeluaran awal bulan per kategori Laba Rugi mockup:
            // Bahan baku & kemasan: 7.900.000 (+ 180.000 + 120.000 = 8.200.000)
            [
                'id_kategori' => $catIds['KELUAR:Bahan Baku & Kemasan'],
                'tanggal' => $monthStart->toDateString(),
                'jenis' => 'KELUAR',
                'nominal' => 7900000,
                'deskripsi' => 'Stok bahan baku produksi bulanan',
                'sumber' => 'web',
                'created_at' => $monthStart->copy()->setTime(11, 30),
            ],
            // Sewa tempat usaha: 2.500.000
            [
                'id_kategori' => $catIds['KELUAR:Sewa Tempat Usaha'],
                'tanggal' => $monthStart->toDateString(),
                'jenis' => 'KELUAR',
                'nominal' => 2500000,
                'deskripsi' => 'Sewa tempat usaha',
                'sumber' => 'web',
                'created_at' => $monthStart->copy()->setTime(12, 0),
            ],
            // Listrik & air: 750.000 (+ 250.000 = 1.000.000)
            [
                'id_kategori' => $catIds['KELUAR:Listrik & Air'],
                'tanggal' => $monthStart->toDateString(),
                'jenis' => 'KELUAR',
                'nominal' => 750000,
                'deskripsi' => 'Tagihan air & internet usaha',
                'sumber' => 'web',
                'created_at' => $monthStart->copy()->setTime(13, 0),
            ],
            // Pengiriman & operasional lain: 675.000 (+ 75.000 = 750.000)
            [
                'id_kategori' => $catIds['KELUAR:Operasional'],
                'tanggal' => $monthStart->toDateString(),
                'jenis' => 'KELUAR',
                'nominal' => 675000,
                'deskripsi' => 'Biaya operasional harian & kurir',
                'sumber' => 'web',
                'created_at' => $monthStart->copy()->setTime(14, 0),
            ],
        ];

        foreach ($m0Bulk as $item) {
            $rows[] = array_merge($item, [
                'id_user' => $ownerId,
                'updated_at' => $item['created_at'],
            ]);
        }

        // 8 Transaksi Terbaru (Urutan persis mockup "Kasku — Transactions.png" & "Dashboard.png")
        $latest8 = [
            ['cat' => 'KELUAR:Operasional', 'date' => $day3, 'time' => '09:10', 'jenis' => 'KELUAR', 'nominal' => 75000, 'desc' => 'Biaya pengiriman', 'src' => 'telegram'],
            ['cat' => 'MASUK:Penjualan Online', 'date' => $day3, 'time' => '14:20', 'jenis' => 'MASUK', 'nominal' => 425000, 'desc' => 'Penjualan online', 'src' => 'telegram'],
            ['cat' => 'KELUAR:Bahan Baku & Kemasan', 'date' => $day2, 'time' => '10:15', 'jenis' => 'KELUAR', 'nominal' => 120000, 'desc' => 'Pembelian kemasan', 'src' => 'telegram'],
            ['cat' => 'MASUK:Penjualan', 'date' => $day2, 'time' => '16:45', 'jenis' => 'MASUK', 'nominal' => 650000, 'desc' => 'Penjualan toko', 'src' => 'web_chat'],
            ['cat' => 'KELUAR:Listrik & Air', 'date' => $day1, 'time' => '11:05', 'jenis' => 'KELUAR', 'nominal' => 250000, 'desc' => 'Tagihan listrik', 'src' => 'web'],
            ['cat' => 'MASUK:Penjualan Online', 'date' => $day1, 'time' => '15:30', 'jenis' => 'MASUK', 'nominal' => 875000, 'desc' => 'Penjualan online', 'src' => 'telegram'],
            ['cat' => 'KELUAR:Bahan Baku & Kemasan', 'date' => $day0, 'time' => '08:55', 'jenis' => 'KELUAR', 'nominal' => 180000, 'desc' => 'Pembelian bahan baku', 'src' => 'telegram'],
            ['cat' => 'MASUK:Penjualan', 'date' => $day0, 'time' => '09:41', 'jenis' => 'MASUK', 'nominal' => 350000, 'desc' => 'Penjualan produk', 'src' => 'web_chat'],
        ];

        foreach ($latest8 as $item) {
            [$h, $min] = explode(':', $item['time']);
            $ts = $item['date']->copy()->setTime((int) $h, (int) $min);
            $rows[] = [
                'id_user' => $ownerId,
                'id_kategori' => $catIds[$item['cat']],
                'tanggal' => $item['date']->toDateString(),
                'jenis' => $item['jenis'],
                'nominal' => $item['nominal'],
                'deskripsi' => $item['desc'],
                'sumber' => $item['src'],
                'created_at' => $ts,
                'updated_at' => $ts,
            ];
        }

        DB::table('transactions')->insert($rows);

        // 5. Riwayat Chat Awal Asisten Kasku (sesuai mockup)
        $chatTime = $day0->copy()->setTime(9, 41);
        DB::table('chat_messages')->insert([
            [
                'id_user' => $ownerId,
                'sender' => 'bot',
                'channel' => 'web_chat',
                'message' => "Halo! Mau catat transaksi?\nKetik nominal, tipe, dan keterangan.",
                'meta' => null,
                'created_at' => $chatTime->copy()->subMinutes(2),
                'updated_at' => $chatTime->copy()->subMinutes(2),
            ],
            [
                'id_user' => $ownerId,
                'sender' => 'user',
                'channel' => 'web_chat',
                'message' => 'Masuk 350000 penjualan produk',
                'meta' => null,
                'created_at' => $chatTime->copy()->subMinute(),
                'updated_at' => $chatTime->copy()->subMinute(),
            ],
            [
                'id_user' => $ownerId,
                'sender' => 'bot',
                'channel' => 'web_chat',
                'message' => 'Pemasukan Rp350.000 tercatat.',
                'meta' => json_encode([
                    'type' => 'transaction_recorded',
                    'jenis' => 'MASUK',
                    'nominal' => 350000,
                    'deskripsi' => 'Penjualan produk',
                    'tanggal' => $day0->translatedFormat('d M Y'),
                ]),
                'created_at' => $chatTime,
                'updated_at' => $chatTime,
            ],
        ]);
    }
}
