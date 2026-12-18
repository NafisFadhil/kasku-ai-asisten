<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Dashboard' }} — Kasku</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F8F7] text-[#162420] antialiased">
    @php
        $showAssistantColumn = !request()->routeIs('assistant.index');
        $isReportsActive = request()->routeIs('reports.*');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Desktop Left Sidebar --}}
        <aside class="hidden lg:flex lg:w-[248px] lg:shrink-0 bg-white border-r border-[#E7ECEA] flex-col justify-between p-4 sticky top-0 h-screen">
            <div>
                {{-- Brand --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-2 py-1.5 mb-1">
                    <div class="w-8 h-8 rounded-lg bg-[#0F7E62] flex items-center justify-center text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h4"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-[#162420]">kasku</span>
                </a>
                <div class="px-2 text-[10px] font-semibold tracking-wider text-[#81918C] uppercase mb-4">Asisten Keuangan UMKM</div>

                {{-- Workspace Switcher Card --}}
                <div class="rounded-xl border border-[#E7ECEA] bg-[#FAFBFB] px-3 py-2.5 flex items-center justify-between mb-6">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-7 h-7 rounded-lg bg-white border border-[#E7ECEA] flex items-center justify-center text-[#4A5954] shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1-5h16l1 5M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-6h6v6"/>
                            </svg>
                        </div>
                        <div class="truncate">
                            <div class="text-xs font-semibold text-[#162420] truncate">{{ $authUser->nama_usaha }}</div>
                            <div class="text-[11px] text-[#7D8C87]">Ruang usaha</div>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-[#81918C] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                {{-- Navigation --}}
                <div class="px-2 text-[10px] font-semibold tracking-wider text-[#81918C] uppercase mb-2">Workspace</div>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('dashboard', 'home') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('transactions.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                        Transactions
                    </a>
                    <a href="{{ route('reports.profit-loss') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('reports.profit-loss') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/>
                        </svg>
                        Profit/Loss
                    </a>
                    <a href="{{ route('reports.balance-sheet') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('reports.balance-sheet') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Balance Sheet
                    </a>
                    <a href="{{ route('categories.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('categories.*') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Kategori
                    </a>
                </nav>
            </div>

            <div class="space-y-4">
                {{-- Guide Promo Card --}}
                <div class="rounded-2xl bg-[#EBF7F3] border border-[#D1ECE3] p-4">
                    <div class="text-xs font-bold text-[#162420] leading-snug mb-1">Keuangan lebih rapi, cukup lewat chat.</div>
                    <p class="text-[11px] text-[#5B6B66] leading-relaxed mb-3">Catat transaksi tanpa ribet. Kasku bantu sisanya.</p>
                    <a href="{{ route('help.index') }}" class="inline-flex items-center justify-between w-full text-xs font-semibold text-[#0F7E62] hover:text-[#0C664F]">
                        <span>Lihat panduan</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                {{-- Bottom Links --}}
                <div class="space-y-1 pt-1">
                    <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('settings.*') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Pengaturan
                    </a>
                    <a href="{{ route('help.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('help.*') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#4A5954] hover:bg-[#F6F8F7]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Pusat bantuan
                    </a>
                </div>

                {{-- Footer User Card --}}
                <div class="pt-3 border-t border-[#EDF1EF] flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-[#F6F8F7] border border-[#E7ECEA] flex items-center justify-center text-[#4A5954] shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="truncate">
                            <div class="text-xs font-semibold text-[#162420] truncate">{{ $authUser->nama }}</div>
                            <div class="text-[11px] text-[#7D8C87] truncate">{{ $authUser->role_label }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="p-1.5 rounded-lg text-[#7D8C87] hover:text-[#C94A38] hover:bg-[#FDF0EE] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Wrapper --}}
        <div class="flex-1 flex flex-col min-w-0 pb-20 lg:pb-0">
            {{-- Mobile Top Header --}}
            <header class="lg:hidden bg-white border-b border-[#E7ECEA] px-4 py-3 flex items-center justify-between sticky top-0 z-30">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#0F7E62] flex items-center justify-center text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-base font-bold leading-tight text-[#162420]">kasku</div>
                        <div class="text-[11px] text-[#667772]">{{ $authUser->nama_usaha }}</div>
                    </div>
                </a>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EBF7F3] px-3 py-1 text-xs font-semibold text-[#0F7E62]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0F7E62]"></span>
                        {{ $authUser->role_label }}
                    </span>
                    <a href="{{ route('settings.index') }}" class="p-2 rounded-xl border border-[#E7ECEA] text-[#4A5954]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        </svg>
                    </a>
                </div>
            </header>

            {{-- Desktop Top Breadcrumb Bar --}}
            <header class="hidden lg:flex items-center justify-between bg-white border-b border-[#E7ECEA] px-7 py-3.5">
                <div class="flex items-center gap-2 text-xs text-[#7D8C87]">
                    <span>Workspace</span>
                    <span>&rsaquo;</span>
                    <span class="font-semibold text-[#162420]">{{ $pageTitle ?? 'Dashboard' }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEA] bg-[#FAFBFB] px-3 py-1 text-xs font-medium text-[#4A5954]">
                        <span class="w-2 h-2 rounded-full bg-[#0F7E62]"></span>
                        {{ $authUser->role_label }} · Data Demo
                    </span>
                    <a href="{{ route('help.index') }}" class="p-2 rounded-lg text-[#667772] hover:bg-[#F6F8F7]" title="Pusat Bantuan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </a>
                    <a href="{{ route('settings.index') }}" class="p-2 rounded-lg text-[#667772] hover:bg-[#F6F8F7]" title="Pengaturan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1-5h16l1 5M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-6h6v6"/>
                        </svg>
                    </a>
                </div>
            </header>

            {{-- Flash Alerts --}}
            <div class="px-4 lg:px-7 pt-4">
                @if(session('success'))
                    <div class="mb-3 rounded-xl bg-[#EBF7F3] border border-[#D1ECE3] px-4 py-3 text-sm text-[#0F7E62] flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-3 rounded-xl bg-[#FDF0EE] border border-[#F5D0CA] px-4 py-3 text-sm text-[#C94A38] flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold">&times;</button>
                    </div>
                @endif
            </div>

            {{-- Main Content + Right Assistant Column --}}
            <main class="flex-1 px-4 lg:px-7 pb-8 pt-2">
                <div class="flex flex-col xl:flex-row gap-6 items-start">
                    <div class="flex-1 min-w-0 w-full">
                        @yield('content')
                    </div>

                    @if($showAssistantColumn)
                        <div class="hidden xl:block w-[350px] shrink-0 sticky top-6">
                            @include('partials.assistant-panel')
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    {{-- Mobile Bottom Navigation Bar (Matching Mockup 01-09) --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-[#E7ECEA] px-2 py-1.5 grid grid-cols-4 gap-1 z-40">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-medium {{ request()->routeIs('dashboard', 'home') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#667772]' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/>
            </svg>
            Dashboard
        </a>
        <a href="{{ route('transactions.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-medium {{ request()->routeIs('transactions.*') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#667772]' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
            Transaksi
        </a>
        <a href="{{ route('reports.profit-loss') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-medium {{ $isReportsActive ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#667772]' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/>
            </svg>
            Laporan
        </a>
        <a href="{{ route('assistant.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-medium {{ request()->routeIs('assistant.*') ? 'bg-[#EBF7F3] text-[#0F7E62] font-semibold' : 'text-[#667772]' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Asisten
        </a>
    </nav>

    @include('partials.modals')
    @stack('scripts')
</body>
</html>
