<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#162420]">{{ $heading }}</h1>
        <p class="text-sm text-[#667772] mt-0.5">{{ $subheading }}</p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
            <div class="relative">
                <select name="preset" onchange="this.form.submit()" class="appearance-none rounded-xl border border-[#DCE4E1] bg-white pl-9 pr-8 py-2 text-xs font-medium text-[#162420] shadow-xs focus:border-[#0F7E62] focus:outline-none">
                    <option value="bulan_ini" {{ ($period['preset'] ?? 'bulan_ini') === 'bulan_ini' ? 'selected' : '' }}>{{ $period['label'] }} (Bulan ini)</option>
                    <option value="hari_ini" {{ ($period['preset'] ?? '') === 'hari_ini' ? 'selected' : '' }}>Hari ini</option>
                    <option value="minggu_ini" {{ ($period['preset'] ?? '') === 'minggu_ini' ? 'selected' : '' }}>Minggu ini</option>
                    <option value="bulan_lalu" {{ ($period['preset'] ?? '') === 'bulan_lalu' ? 'selected' : '' }}>Bulan lalu</option>
                    <option value="enam_bulan" {{ ($period['preset'] ?? '') === 'enam_bulan' ? 'selected' : '' }}>6 bulan terakhir</option>
                    <option value="semua" {{ ($period['preset'] ?? '') === 'semua' ? 'selected' : '' }}>Semua periode</option>
                </select>
                <svg class="w-4 h-4 text-[#667772] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <svg class="w-3.5 h-3.5 text-[#667772] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </form>

        @if(in_array($authUser->peran_akses, ['pemilik_umkm', 'konsultan_umkm'], true))
            <button type="button" onclick="openPdfPreviewModal()" class="inline-flex items-center gap-2 rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-xs font-semibold px-4 py-2.5 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                </svg>
                Export to PDF
            </button>
        @else
            <span title="Ekspor hanya tersedia untuk Pemilik & Konsultan UMKM" class="inline-flex items-center gap-2 rounded-xl bg-[#E7ECEA] text-[#7D8C87] text-xs font-semibold px-4 py-2.5 cursor-not-allowed">
                Export (Pemilik/Konsultan)
            </span>
        @endif
    </div>
</div>
