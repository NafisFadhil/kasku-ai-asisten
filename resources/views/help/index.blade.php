@extends('layouts.app')

@section('content')
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-[#162420]">Pusat Bantuan</h1>
        <p class="text-sm text-[#667772]">Panduan format perintah pencatatan transaksi melalui Asisten Kasku &amp; Bot Telegram.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @php
            $commands = [
                ['cmd' => 'Masuk 350000 penjualan produk', 'desc' => 'Mencatat pemasukan kas usaha (F-02). Mendukung format 350.000 atau 350rb.'],
                ['cmd' => 'Keluar 50000 beli kemasan', 'desc' => 'Mencatat pengeluaran kas usaha (F-03) dan otomatis memilih kategori yang sesuai.'],
                ['cmd' => 'Cek saldo', 'desc' => 'Menampilkan total pemasukan, total pengeluaran, dan saldo kas terkini (F-04).'],
                ['cmd' => 'Riwayat', 'desc' => 'Menampilkan 5 transaksi terbaru pada ruang usaha Anda (F-05).'],
                ['cmd' => 'Laba rugi', 'desc' => 'Menampilkan ringkasan pendapatan, beban usaha, dan laba/rugi bersih bulan ini (F-07).'],
                ['cmd' => 'Neraca', 'desc' => 'Menampilkan posisi Aset Kas, Utang, dan Ekuitas secara seimbang (F-08).'],
                ['cmd' => 'Batal', 'desc' => 'Membatalkan 1 transaksi terakhir jika terjadi salah ketik (khusus Pemilik UMKM).'],
                ['cmd' => 'Bantuan', 'desc' => 'Menampilkan daftar perintah dan contoh penggunaan di chatbot (F-06).'],
            ];
        @endphp

        @foreach($commands as $item)
            <div class="rounded-2xl bg-white border border-[#E7ECEA] p-5 shadow-xs flex flex-col justify-between gap-3">
                <div>
                    <div class="inline-block rounded-lg bg-[#EBF7F3] border border-[#D1ECE3] px-3 py-1.5 text-xs font-bold text-[#0F7E62] mb-2">
                        {{ $item['cmd'] }}
                    </div>
                    <p class="text-xs text-[#5B6B66] leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                <div>
                    <button type="button" onclick="sendQuickCommand(@js($item['cmd']))" class="text-xs font-semibold text-[#0F7E62] hover:underline">
                        Coba perintah ini di Asisten &rarr;
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endsection
