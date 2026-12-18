@extends('layouts.app')

@section('content')
    @include('partials.period-toolbar', [
        'heading' => 'Transactions',
        'subheading' => 'Semua catatan kas usaha dalam satu tempat.',
    ])

    @include('partials.kpi-cards')

    {{-- Mobile Summary Banner + CTA (Matching 02 · Transaksi mobile.png) --}}
    <div class="lg:hidden space-y-3 mb-5">
        <div class="rounded-2xl bg-[#EBF7F3] border border-[#D1ECE3] p-4">
            <div class="text-lg font-bold text-[#162420]">{{ $transactions->total() }} transaksi</div>
            <div class="text-xs text-[#5B6B66]">Pemasukan &amp; pengeluaran {{ $period['month_label'] }}</div>
        </div>
        @if(in_array($authUser->peran_akses, ['pemilik_umkm', 'staf_keuangan'], true))
            <button type="button" onclick="openChatDraftModal()" class="w-full rounded-2xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3.5 shadow-sm transition">
                Catat transaksi lewat chat
            </button>
        @endif
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('transactions.index') }}" class="rounded-2xl bg-white border border-[#E7ECEA] p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="preset" value="{{ $period['preset'] }}">
        <input type="text" name="search" value="{{ $filter['search'] ?? '' }}" placeholder="Cari keterangan transaksi..." class="flex-1 rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2 text-xs focus:border-[#0F7E62] focus:bg-white focus:outline-none">
        <select name="jenis" class="rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2 text-xs">
            <option value="">Semua Tipe</option>
            <option value="MASUK" {{ ($filter['jenis'] ?? '') === 'MASUK' ? 'selected' : '' }}>Income (Masuk)</option>
            <option value="KELUAR" {{ ($filter['jenis'] ?? '') === 'KELUAR' ? 'selected' : '' }}>Expense (Keluar)</option>
        </select>
        <select name="id_kategori" class="rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2 text-xs">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id_kategori }}" {{ (string) ($filter['id_kategori'] ?? '') === (string) $cat->id_kategori ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-[#162420] text-white text-xs font-semibold px-4 py-2">Filter</button>
    </form>

    {{-- Desktop Table Card (Matching Kasku — Transactions.png) --}}
    <div class="hidden lg:block rounded-2xl bg-white border border-[#E7ECEA] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EDF1EF] flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#162420]">Riwayat transaksi</h2>
                <p class="text-xs text-[#667772]">{{ $period['month_label'] }} · {{ $transactions->total() }} transaksi</p>
            </div>
            <div class="flex items-center gap-2">
                @if(in_array($authUser->peran_akses, ['pemilik_umkm', 'staf_keuangan'], true))
                    <button type="button" onclick="openModal('webTransactionModal')" class="rounded-xl border border-[#DCE4E1] hover:bg-[#F6F8F7] text-[#162420] text-xs font-semibold px-3.5 py-2.5 transition">
                        + Tambah Manual
                    </button>
                    <button type="button" onclick="openChatDraftModal()" class="rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-xs font-semibold px-4 py-2.5 transition">
                        Catat lewat asisten
                    </button>
                @endif
                @if($authUser->peran_akses === 'pemilik_umkm')
                    <form method="POST" action="{{ route('transactions.cancel-last') }}" onsubmit="return confirm('Batalkan transaksi terakhir?')">
                        @csrf
                        <button type="submit" class="rounded-xl border border-[#F5D0CA] bg-[#FDF0EE] hover:bg-[#FBE2DE] text-[#C94A38] text-xs font-semibold px-3.5 py-2.5 transition">
                            Batalkan Terakhir
                        </button>
                    </form>
                @endif
            </div>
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
                    @forelse($transactions as $tx)
                        @php $isMasuk = $tx->jenis === 'MASUK'; @endphp
                        <tr class="hover:bg-[#FAFBFB] cursor-pointer transition" onclick="window.location='{{ route('transactions.show', $tx->id_transaksi) }}'">
                            <td class="px-5 py-3.5 text-xs text-[#4A5954] whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($tx->tanggal)->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="text-xs font-semibold text-[#162420]">{{ $tx->deskripsi }}</div>
                                <div class="text-[11px] text-[#7D8C87]">{{ $tx->category?->nama_kategori ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $isMasuk ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                                    {{ $isMasuk ? 'Income' : 'Expense' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-xs tabular-nums whitespace-nowrap {{ $isMasuk ? 'text-[#0F7E62]' : 'text-[#162420]' }}">
                                {{ $isMasuk ? '+' : '−' }}Rp{{ number_format($tx->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-xs text-[#7D8C87]">Tidak ada transaksi yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3.5 border-t border-[#EDF1EF] flex items-center justify-between text-xs text-[#7D8C87]">
            <div>{{ $transactions->links() }}</div>
            <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#DCE4E1] px-4 py-2 font-semibold text-[#162420] hover:bg-[#F6F8F7]">Kembali ke dashboard</a>
        </div>
    </div>

    {{-- Mobile Card List (Matching 02 · Transaksi mobile.png) --}}
    <div class="lg:hidden space-y-3">
        <h2 class="text-sm font-bold text-[#162420]">Transaksi terbaru</h2>
        @forelse($transactions as $tx)
            @php $isMasuk = $tx->jenis === 'MASUK'; @endphp
            <a href="{{ route('transactions.show', $tx->id_transaksi) }}" class="block rounded-2xl bg-white border border-[#E7ECEA] p-4 shadow-2xs">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isMasuk ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                @if($isMasuk)
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17m0 0h8m-8 0V9"/>
                                @endif
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-[#162420] truncate">{{ $tx->deskripsi }}</div>
                            <div class="text-xs text-[#7D8C87]">{{ $tx->category?->nama_kategori ?? '-' }} · {{ \Carbon\Carbon::parse($tx->tanggal)->locale('id')->translatedFormat('d M Y') }}</div>
                            <div class="text-sm font-bold tabular-nums mt-1 {{ $isMasuk ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">
                                {{ $isMasuk ? '+' : '−' }}Rp{{ number_format($tx->nominal, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <span class="text-[#0F7E62] text-sm font-bold">&rsaquo;</span>
                </div>
            </a>
        @empty
            <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 text-center text-xs text-[#7D8C87]">Belum ada transaksi.</div>
        @endforelse
        <div class="pt-2">{{ $transactions->links() }}</div>
    </div>
@endsection
