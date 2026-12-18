@extends('layouts.app')

@section('content')
    @php $n = $ringkasan->neraca; @endphp

    {{-- Mobile Segmented Tab (Matching 08 · Neraca mobile.png) --}}
    <div class="lg:hidden mb-4">
        <h1 class="text-2xl font-bold text-[#162420] mb-0.5">Laporan keuangan</h1>
        <p class="text-xs text-[#667772] mb-3">Ringkasan keuangan {{ $authUser->nama_usaha }}.</p>
        <div class="grid grid-cols-2 rounded-2xl bg-[#EAEFEC] p-1">
            <a href="{{ route('reports.profit-loss') }}" class="text-center rounded-xl py-2 text-xs font-medium text-[#667772]">Laba rugi</a>
            <a href="{{ route('reports.balance-sheet') }}" class="text-center rounded-xl bg-white py-2 text-xs font-bold text-[#0F7E62] shadow-2xs">Neraca</a>
        </div>
    </div>

    <div class="hidden lg:block">
        @include('partials.period-toolbar', [
            'heading' => 'Balance Sheet',
            'subheading' => 'Ketahui posisi aset, kewajiban, dan ekuitas usaha.',
        ])
    </div>

    @include('partials.kpi-cards')

    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 shadow-xs">
        <div class="pb-4 border-b border-[#EDF1EF] mb-5">
            <h2 class="text-lg font-bold text-[#162420]">Neraca sederhana</h2>
            <p class="text-xs text-[#667772]">{{ $authUser->nama_usaha }} · Per {{ $period['end']->locale('id')->translatedFormat('d F Y') }}</p>
        </div>

        {{-- ASET --}}
        <div class="mb-6">
            <div class="text-[11px] font-bold tracking-wider text-[#81918C] uppercase mb-3">Aset</div>
            <div class="flex items-center justify-between text-sm mb-3">
                <span class="text-[#4A5954]">Kas usaha</span>
                <span class="font-semibold text-[#162420] tabular-nums">Rp{{ number_format($n['aset_kas'] ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="rounded-xl bg-[#EEF4FF] px-4 py-3 flex items-center justify-between text-sm">
                <span class="font-bold text-[#162420]">Total aset</span>
                <span class="font-bold text-[#3B6FD8] tabular-nums">Rp{{ number_format($n['total_aset'] ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- KEWAJIBAN --}}
        <div class="mb-6">
            <div class="text-[11px] font-bold tracking-wider text-[#81918C] uppercase mb-3">Kewajiban</div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#4A5954]">Utang usaha</span>
                <span class="font-semibold text-[#162420] tabular-nums">Rp{{ number_format($n['kewajiban_utang'] ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- EKUITAS --}}
        <div class="mb-6 border-t border-[#EDF1EF] pt-5">
            <div class="text-[11px] font-bold tracking-wider text-[#81918C] uppercase mb-3">Ekuitas</div>
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[#4A5954]">Modal awal</span>
                    <span class="font-semibold text-[#162420] tabular-nums">Rp{{ number_format($n['modal_awal'] ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#4A5954]">Akumulasi laba usaha</span>
                    <span class="font-semibold text-[#162420] tabular-nums">Rp{{ number_format($n['akumulasi_laba'] ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- PERSAMAAN NERACA --}}
        <div class="rounded-2xl bg-[#EBF7F3] border border-[#D1ECE3] p-5 mb-4">
            <div class="text-xs font-bold text-[#0F7E62] mb-1">Aset = Kewajiban + Ekuitas</div>
            <div class="text-xl font-bold text-[#0F7E62] tabular-nums mb-1">
                Rp{{ number_format($n['total_aset'] ?? 0, 0, ',', '.') }} = Rp{{ number_format($n['total_kewajiban'] ?? 0, 0, ',', '.') }} + Rp{{ number_format($n['total_ekuitas'] ?? 0, 0, ',', '.') }}
            </div>
            <div class="text-xs font-semibold text-[#0F7E62]">Neraca seimbang</div>
        </div>

        <p class="text-[11px] text-[#7D8C87]">
            Neraca berbasis kas sesuai persamaan dasar akuntansi usaha mikro (SKPL §3.7). Atur Modal Awal pada halaman <a href="{{ route('settings.index') }}" class="text-[#0F7E62] underline">Pengaturan</a>.
        </p>
    </div>
@endsection
