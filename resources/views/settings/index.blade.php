@extends('layouts.app')

@section('content')
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-[#162420]">Pengaturan</h1>
        <p class="text-sm text-[#667772]">Profil usaha, integrasi Bot Telegram, dan kontrol data demo.</p>
    </div>

    <div class="space-y-5">
        {{-- Integrasi Bot Telegram --}}
        <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#162420]">Integrasi Bot Telegram</h2>
                    <p class="text-xs text-[#667772]">Hubungkan bot Telegram dari @BotFather untuk mencatat transaksi via chat.</p>
                </div>
                @if($telegramConfigured)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EBF7F3] border border-[#D1ECE3] px-3 py-1 text-xs font-semibold text-[#0F7E62]">
                        <span class="w-2 h-2 rounded-full bg-[#0F7E62]"></span> Token Terkonfigurasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FDF0EE] border border-[#F5D0CA] px-3 py-1 text-xs font-semibold text-[#C94A38]">
                        <span class="w-2 h-2 rounded-full bg-[#C94A38]"></span> Menunggu Token (.env)
                    </span>
                @endif
            </div>

            <form method="POST" action="{{ route('settings.telegram') }}" class="flex flex-col sm:flex-row gap-3 mb-5">
                @csrf
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-[#4A5954] mb-1">Telegram Chat ID Anda</label>
                    <input type="text" name="chat_id" value="{{ $authUser->chat_id }}" placeholder="Misal: 123456789 (atau ketik /hubungkan {{ $authUser->email }} di bot)" class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2.5 text-xs">
                </div>
                <div class="sm:self-end">
                    <button type="submit" class="w-full sm:w-auto rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-xs font-semibold px-5 py-2.5 transition">Simpan Chat ID</button>
                </div>
            </form>

            <div class="rounded-xl bg-[#F6F8F7] border border-[#E7ECEA] p-4 text-xs text-[#4A5954] space-y-2">
                <div class="font-bold text-[#162420]">Langkah Cepat Konfigurasi Bot Telegram Nanti:</div>
                <ol class="list-decimal list-inside space-y-1">
                    <li>Buat bot di Telegram melalui <strong>@BotFather</strong> dan salin token API.</li>
                    <li>Isi <code class="bg-white px-1.5 py-0.5 rounded border border-[#E7ECEA]">TELEGRAM_BOT_TOKEN=...</code> pada file <code class="bg-white px-1.5 py-0.5 rounded border border-[#E7ECEA]">kasku-app/.env</code>.</li>
                    <li>Untuk demo lokal tanpa ngrok/VPS, jalankan: <code class="bg-white px-1.5 py-0.5 rounded border border-[#E7ECEA]">php artisan telegram:poll</code></li>
                    <li>Atau jika sudah di server HTTPS, daftarkan webhook: <code class="bg-white px-1.5 py-0.5 rounded border border-[#E7ECEA]">php artisan telegram:set-webhook https://domain-anda/api/webhook/telegram</code></li>
                    <li>Di chat bot Telegram, kirim <code class="bg-white px-1.5 py-0.5 rounded border border-[#E7ECEA]">/hubungkan {{ $authUser->email }}</code> untuk langsung menautkan akun.</li>
                </ol>
            </div>
        </div>

        {{-- Profil Usaha & Modal Awal (Khusus Pemilik) --}}
        <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 shadow-xs">
            <h2 class="text-base font-bold text-[#162420] mb-1">Profil Ruang Usaha</h2>
            <p class="text-xs text-[#667772] mb-4">Modal awal memengaruhi perhitungan ekuitas pada Laporan Neraca.</p>

            @if($authUser->peran_akses === 'pemilik_umkm')
                <form method="POST" action="{{ route('settings.profile') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#4A5954] mb-1">Nama Usaha</label>
                            <input type="text" name="nama_usaha" value="{{ $authUser->nama_usaha }}" required class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4A5954] mb-1">Nama Pemilik</label>
                            <input type="text" name="nama_pemilik" value="{{ $authUser->nama_pemilik }}" required class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#4A5954] mb-1">Modal Awal (Rp)</label>
                        <input type="number" name="modal_awal" min="0" step="1000" value="{{ (int) $authUser->modal_awal }}" required class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2.5 text-sm">
                    </div>
                    <button type="submit" class="rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-xs font-semibold px-5 py-2.5 transition">Simpan Perubahan</button>
                </form>
            @else
                <div class="text-xs text-[#667772]">Pengaturan profil usaha dan reset demo hanya dapat diubah oleh Pemilik UMKM.</div>
            @endif
        </div>

        {{-- Reset Data Demo --}}
        @if($authUser->peran_akses === 'pemilik_umkm')
            <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#162420]">Reset Data Contoh Demo</h2>
                    <p class="text-xs text-[#667772]">Kembalikan transaksi Toko Sejahtera ke angka awal mockup (Rp24.850.000 / Rp12.450.000 / Rp12.400.000).</p>
                </div>
                <form method="POST" action="{{ route('settings.reset-demo') }}" onsubmit="return confirm('Reset semua data ke kondisi awal demo?')">
                    @csrf
                    <button type="submit" class="rounded-xl border border-[#F5D0CA] bg-[#FDF0EE] hover:bg-[#FBE2DE] text-[#C94A38] text-xs font-semibold px-4 py-2.5 transition">
                        Reset Data Demo
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
