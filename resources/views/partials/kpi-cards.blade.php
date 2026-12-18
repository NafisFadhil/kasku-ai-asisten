@php
    $incomeUp = $ringkasan->incomeGrowthPercent >= 0;
    $expenseUp = $ringkasan->expenseGrowthPercent >= 0;
@endphp

{{-- Mobile KPI Layout (Current Balance hero on top, Income & Expense side-by-side below, matching Mockup 01) --}}
<div class="grid grid-cols-2 gap-3 mb-5 lg:hidden">
    <div class="col-span-2 rounded-2xl bg-white border border-[#E7ECEA] p-4 shadow-xs">
        <div class="flex items-start justify-between mb-1">
            <span class="text-xs font-medium text-[#667772]">Current Balance</span>
            <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#3B6FD8] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h4"/>
                </svg>
            </span>
        </div>
        <div data-kpi-balance class="text-2xl font-bold tracking-tight text-[#162420] tabular-nums mb-2">
            Rp{{ number_format($ringkasan->saldoAkhir, 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="font-semibold text-[#0F7E62]">Kas tersedia</span>
            <span class="text-[#7D8C87]">Pemasukan &minus; pengeluaran</span>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-4 shadow-xs">
        <div class="text-xs font-medium text-[#667772] mb-1">Total Income</div>
        <div data-kpi-income class="text-base font-bold text-[#162420] tabular-nums mb-1.5">
            Rp{{ number_format($ringkasan->totalMasuk, 0, ',', '.') }}
        </div>
        <div class="text-[11px] text-[#667772]">
            <span class="font-semibold {{ $incomeUp ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">
                {{ $incomeUp ? '↑' : '↓' }} {{ number_format(abs($ringkasan->incomeGrowthPercent), 1, ',', '.') }}%
            </span>
            dari bulan lalu
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-4 shadow-xs">
        <div class="text-xs font-medium text-[#667772] mb-1">Total Expense</div>
        <div data-kpi-expense class="text-base font-bold text-[#162420] tabular-nums mb-1.5">
            Rp{{ number_format($ringkasan->totalKeluar, 0, ',', '.') }}
        </div>
        <div class="text-[11px] text-[#667772]">
            <span class="font-semibold {{ $expenseUp ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">
                {{ $expenseUp ? '↑' : '↓' }} {{ number_format(abs($ringkasan->expenseGrowthPercent), 1, ',', '.') }}%
            </span>
            dari bulan lalu
        </div>
    </div>
</div>

{{-- Desktop KPI Layout (3 Equal Columns matching Dashboard/Transactions/Profit-Loss/Balance Sheet) --}}
<div class="hidden lg:grid grid-cols-3 gap-4 mb-5">
    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-5 shadow-xs">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-medium text-[#667772]">Total Income</span>
            <span class="w-8 h-8 rounded-xl bg-[#EBF7F3] text-[#0F7E62] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/>
                </svg>
            </span>
        </div>
        <div data-kpi-income class="text-2xl font-bold tracking-tight text-[#162420] tabular-nums mb-3">
            Rp{{ number_format($ringkasan->totalMasuk, 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="inline-flex items-center rounded-md px-2 py-0.5 font-semibold {{ $incomeUp ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                {{ $incomeUp ? '↑' : '↓' }} {{ number_format(abs($ringkasan->incomeGrowthPercent), 1, ',', '.') }}%
            </span>
            <span class="text-[#7D8C87]">dari bulan lalu</span>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-5 shadow-xs">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-medium text-[#667772]">Total Expense</span>
            <span class="w-8 h-8 rounded-xl bg-[#FDF0EE] text-[#C94A38] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17m0 0h8m-8 0V9"/>
                </svg>
            </span>
        </div>
        <div data-kpi-expense class="text-2xl font-bold tracking-tight text-[#162420] tabular-nums mb-3">
            Rp{{ number_format($ringkasan->totalKeluar, 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="inline-flex items-center rounded-md px-2 py-0.5 font-semibold bg-[#FDF0EE] text-[#C94A38]">
                {{ $expenseUp ? '↑' : '↓' }} {{ number_format(abs($ringkasan->expenseGrowthPercent), 1, ',', '.') }}%
            </span>
            <span class="text-[#7D8C87]">dari bulan lalu</span>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-[#E7ECEA] p-5 shadow-xs">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs font-medium text-[#667772]">Current Balance</span>
            <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#3B6FD8] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h4"/>
                </svg>
            </span>
        </div>
        <div data-kpi-balance class="text-2xl font-bold tracking-tight text-[#162420] tabular-nums mb-3">
            Rp{{ number_format($ringkasan->saldoAkhir, 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="inline-flex items-center rounded-md bg-[#EEF4FF] text-[#3B6FD8] px-2 py-0.5 font-semibold">Kas tersedia</span>
            <span class="text-[#7D8C87]">Pemasukan &minus; pengeluaran</span>
        </div>
    </div>
</div>
