@extends('layouts.app')

@section('content')
    @include('partials.period-toolbar', [
        'heading' => 'Dashboard',
        'subheading' => 'Pantau keuangan usaha, tanpa ribet.',
    ])

    @include('partials.kpi-cards')

    {{-- Cash Flow 6-Month Chart (Matching Kasku — Financial dashboard.png & 01 · Dashboard mobile.png) --}}
    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-5 shadow-xs mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-[#162420]">Cash Flow</h2>
                <p class="text-xs text-[#667772]">Arus kas usaha dalam 6 bulan terakhir</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="inline-flex items-center gap-1.5 text-[#4A5954] font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#249B7B]"></span> Income
                </span>
                <span class="inline-flex items-center gap-1.5 text-[#4A5954] font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#9BBBF2]"></span> Expense
                </span>
                <span class="hidden sm:inline-flex rounded-xl border border-[#E7ECEA] bg-[#FAFBFB] px-3 py-1.5 text-[11px] font-medium text-[#4A5954]">6 bulan terakhir</span>
            </div>
        </div>

        <div class="text-[11px] text-[#81918C] mb-2">Dalam juta rupiah</div>
        <div class="h-60 sm:h-64 w-full">
            <canvas id="cashFlowChart"></canvas>
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="rounded-2xl bg-white border border-[#E7ECEA] shadow-xs overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between border-b border-[#EDF1EF]">
            <div>
                <h2 class="text-base font-bold text-[#162420]">Recent Transactions</h2>
                <p class="text-xs text-[#667772]">Catatan terbaru usaha Anda</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-[#0F7E62] hover:text-[#0C664F] inline-flex items-center gap-1">
                <span>Lihat semua</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-[#EDF1EF] text-[11px] font-semibold text-[#7D8C87]">
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Category</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDF1EF] text-sm">
                    @forelse($recentTransactions as $tx)
                        @php $isMasuk = $tx->jenis === 'MASUK'; @endphp
                        <tr class="hover:bg-[#FAFBFB] cursor-pointer transition" onclick="window.location='{{ route('transactions.show', $tx->id_transaksi) }}'">
                            <td class="px-5 py-3.5 text-xs text-[#4A5954] whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($tx->tanggal)->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ $isMasuk ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            @if($isMasuk)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17m0 0h8m-8 0V9"/>
                                            @endif
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-semibold text-[#162420]">{{ $tx->deskripsi }}</div>
                                        <div class="text-[11px] text-[#7D8C87]">{{ $tx->category?->nama_kategori ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $isMasuk ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isMasuk ? 'bg-[#0F7E62]' : 'bg-[#C94A38]' }}"></span>
                                    {{ $isMasuk ? 'Income' : 'Expense' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-xs tabular-nums whitespace-nowrap {{ $isMasuk ? 'text-[#0F7E62]' : 'text-[#162420]' }}">
                                {{ $isMasuk ? '+' : '−' }}Rp{{ number_format($tx->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-xs text-[#7D8C87]">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3.5 border-t border-[#EDF1EF] flex items-center justify-between text-xs text-[#7D8C87]">
            <span>Menampilkan {{ $recentTransactions->count() }} dari {{ $recentTransactions->total() }} transaksi</span>
            <div class="flex items-center gap-2">
                <span>Halaman {{ $recentTransactions->currentPage() }} dari {{ max(1, $recentTransactions->lastPage()) }}</span>
                <div class="flex items-center gap-1">
                    @if($recentTransactions->onFirstPage())
                        <span class="w-7 h-7 rounded-lg border border-[#E7ECEA] flex items-center justify-center text-[#C2CCC8]">&lsaquo;</span>
                    @else
                        <a href="{{ $recentTransactions->previousPageUrl() }}" class="w-7 h-7 rounded-lg border border-[#DCE4E1] hover:bg-[#F6F8F7] flex items-center justify-center text-[#162420]">&lsaquo;</a>
                    @endif
                    @if($recentTransactions->hasMorePages())
                        <a href="{{ $recentTransactions->nextPageUrl() }}" class="w-7 h-7 rounded-lg border border-[#DCE4E1] hover:bg-[#F6F8F7] flex items-center justify-center text-[#162420]">&rsaquo;</a>
                    @else
                        <span class="w-7 h-7 rounded-lg border border-[#E7ECEA] flex items-center justify-center text-[#C2CCC8]">&rsaquo;</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('cashFlowChart');
    if (!canvas || typeof window.Chart === 'undefined') return;

    const trend = @json($ringkasan->trenBulanan);
    const labels = trend.map(t => t.label);
    const incomeData = trend.map(t => Math.round((t.masuk / 1000000) * 10) / 10);
    const expenseData = trend.map(t => Math.round((t.keluar / 1000000) * 10) / 10);
    const currentIndex = trend.findIndex(t => t.is_current);

    const activeMonthBgPlugin = {
        id: 'activeMonthBg',
        beforeDatasetsDraw(chart) {
            if (currentIndex < 0) return;
            const { ctx, chartArea, scales } = chart;
            const xAxis = scales.x;
            const x = xAxis.getPixelForValue(currentIndex);
            const step = xAxis.width / Math.max(1, labels.length);
            const boxWidth = Math.min(72, step * 0.78);

            ctx.save();
            ctx.fillStyle = '#F2F9F6';
            const r = 12;
            const left = x - boxWidth / 2;
            const top = chartArea.top;
            const h = chartArea.bottom - chartArea.top;
            ctx.beginPath();
            ctx.roundRect(left, top, boxWidth, h, r);
            ctx.fill();
            ctx.restore();
        }
    };

    new window.Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Income',
                    data: incomeData,
                    backgroundColor: '#249B7B',
                    borderRadius: 6,
                    barPercentage: 0.72,
                    categoryPercentage: 0.46,
                },
                {
                    label: 'Expense',
                    data: expenseData,
                    backgroundColor: '#9BBBF2',
                    borderRadius: 6,
                    barPercentage: 0.72,
                    categoryPercentage: 0.46,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.dataset.label}: Rp${ctx.raw} jt`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: (ctx) => ctx.index === currentIndex ? '#0F7E62' : '#7D8C87',
                        font: (ctx) => ({
                            family: 'Plus Jakarta Sans',
                            size: 11,
                            weight: ctx.index === currentIndex ? '700' : '500'
                        })
                    }
                },
                y: {
                    beginAtZero: true,
                    suggestedMax: 30,
                    border: { display: false },
                    grid: { color: '#EDF1EF' },
                    ticks: {
                        stepSize: 10,
                        color: '#7D8C87',
                        font: { family: 'Plus Jakarta Sans', size: 11 },
                        callback: (v) => v === 0 ? '0' : `${v} jt`
                    }
                }
            }
        },
        plugins: [activeMonthBgPlugin]
    });
});
</script>
@endpush
