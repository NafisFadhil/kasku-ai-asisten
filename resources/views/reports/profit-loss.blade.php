@extends('layouts.app')

@section('content')
    {{-- Mobile Segmented Tab (Matching 07 · Laba rugi mobile.png) --}}
    <div class="lg:hidden mb-4">
        <h1 class="text-2xl font-bold text-[#162420] mb-0.5">Laporan keuangan</h1>
        <p class="text-xs text-[#667772] mb-3">Ringkasan keuangan {{ $authUser->nama_usaha }}.</p>
        <div class="grid grid-cols-2 rounded-2xl bg-[#EAEFEC] p-1">
            <a href="{{ route('reports.profit-loss') }}" class="text-center rounded-xl bg-white py-2 text-xs font-bold text-[#0F7E62] shadow-2xs">Laba rugi</a>
            <a href="{{ route('reports.balance-sheet') }}" class="text-center rounded-xl py-2 text-xs font-medium text-[#667772]">Neraca</a>
        </div>
    </div>

    <div class="hidden lg:block">
        @include('partials.period-toolbar', [
            'heading' => 'Profit/Loss',
            'subheading' => 'Lihat hasil usaha dan rincian laba rugi Anda.',
        ])
    </div>

    @include('partials.kpi-cards')

    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 shadow-xs">
        <div class="pb-4 border-b border-[#EDF1EF] mb-5">
            <h2 class="text-lg font-bold text-[#162420]">Laporan laba rugi</h2>
            <p class="text-xs text-[#667772]">{{ $authUser->nama_usaha }} · {{ $period['label'] }}</p>
        </div>

        {{-- PENDAPATAN --}}
        <div class="mb-6">
            <div class="text-[11px] font-bold tracking-wider text-[#81918C] uppercase mb-3">Pendapatan</div>
            <div class="space-y-2.5 text-sm mb-3">
                @forelse($ringkasan->rincianPendapatan as $kat => $nilai)
                    <div class="flex items-center justify-between">
                        <span class="text-[#4A5954]">{{ $kat }}</span>
                        <span class="font-semibold text-[#162420] tabular-nums">Rp{{ number_format($nilai, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="flex items-center justify-between text-[#7D8C87]">
                        <span>Penjualan produk &amp; jasa</span>
                        <span class="tabular-nums">Rp0</span>
                    </div>
                @endforelse
            </div>
            <div class="rounded-xl bg-[#FAFBFB] px-4 py-3 flex items-center justify-between text-sm">
                <span class="font-bold text-[#162420]">Total pendapatan</span>
                <span class="font-bold text-[#0F7E62] tabular-nums">Rp{{ number_format($ringkasan->totalMasuk, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- BEBAN USAHA --}}
        <div class="mb-6">
            <div class="text-[11px] font-bold tracking-wider text-[#81918C] uppercase mb-3">Beban Usaha</div>
            <div class="space-y-3 text-sm mb-4">
                @forelse($ringkasan->rincianBeban as $kat => $nilai)
                    <div class="flex items-center justify-between">
                        <span class="text-[#4A5954]">{{ $kat }}</span>
                        <span class="font-semibold text-[#162420] tabular-nums">Rp{{ number_format($nilai, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="flex items-center justify-between text-[#7D8C87]">
                        <span>Belum ada beban usaha tercatat</span>
                        <span class="tabular-nums">Rp0</span>
                    </div>
                @endforelse
            </div>
            <div class="border-t border-[#EDF1EF] pt-3 flex items-center justify-between text-sm">
                <span class="font-bold text-[#162420]">Total beban usaha</span>
                <span class="font-bold text-[#C94A38] tabular-nums">Rp{{ number_format($ringkasan->totalKeluar, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- LABA BERSIH --}}
        @php $isLaba = $ringkasan->labaBersih >= 0; @endphp
        <div class="rounded-2xl {{ $isLaba ? 'bg-[#EBF7F3] border border-[#D1ECE3]' : 'bg-[#FDF0EE] border border-[#F5D0CA]' }} p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <div class="text-sm font-bold {{ $isLaba ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">
                    {{ $isLaba ? 'Laba bersih' : 'Rugi bersih' }}
                </div>
                <div class="text-xs text-[#5B6B66]">Pendapatan dikurangi seluruh beban usaha</div>
            </div>
            <div class="text-2xl font-bold tabular-nums {{ $isLaba ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">
                Rp{{ number_format($ringkasan->labaBersih, 0, ',', '.') }}
            </div>
        </div>

        <p class="text-[11px] text-[#7D8C87]">
            Laporan sederhana berdasarkan transaksi kas yang tercatat. Modal dan pinjaman tidak dihitung sebagai pendapatan.
        </p>
    </div>
@endsection
