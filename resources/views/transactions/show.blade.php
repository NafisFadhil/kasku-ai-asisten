@extends('layouts.app')

@section('content')
    @php $isMasuk = $transaction->jenis === 'MASUK'; @endphp

    <div class="max-w-lg mx-auto lg:mx-0">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('transactions.index') }}" class="w-9 h-9 rounded-xl bg-white border border-[#E7ECEA] flex items-center justify-center text-[#162420] hover:bg-[#F6F8F7]">&lsaquo;</a>
            <h1 class="text-lg font-bold text-[#162420]">Detail transaksi</h1>
        </div>

        <div class="rounded-2xl bg-white border border-[#E7ECEA] p-6 text-center shadow-xs mb-4">
            <div class="w-12 h-12 rounded-2xl mx-auto mb-3 flex items-center justify-center {{ $isMasuk ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    @if($isMasuk)
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7m0 0H9m8 0v8"/>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17m0 0h8m-8 0V9"/>
                    @endif
                </svg>
            </div>
            <div class="text-base font-semibold text-[#162420] mb-1">{{ $transaction->deskripsi }}</div>
            <div class="text-3xl font-bold tabular-nums mb-1 {{ $isMasuk ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">
                {{ $isMasuk ? '+' : '−' }}Rp{{ number_format($transaction->nominal, 0, ',', '.') }}
            </div>
            <div class="text-xs text-[#7D8C87]">
                {{ $isMasuk ? 'Income' : 'Expense' }} · {{ $transaction->category?->nama_kategori ?? '-' }}
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-[#E7ECEA] p-5 shadow-xs mb-4">
            <h2 class="text-sm font-bold text-[#162420] mb-3">Detail transaksi</h2>
            <div class="divide-y divide-[#EDF1EF] text-xs">
                <div class="py-3 flex justify-between"><span class="text-[#7D8C87]">Tanggal</span><span class="font-semibold text-[#162420]">{{ \Carbon\Carbon::parse($transaction->tanggal)->locale('id')->translatedFormat('d M Y') }}</span></div>
                <div class="py-3 flex justify-between"><span class="text-[#7D8C87]">Jenis</span><span class="font-semibold {{ $isMasuk ? 'text-[#0F7E62]' : 'text-[#C94A38]' }}">{{ $isMasuk ? 'Pemasukan' : 'Pengeluaran' }}</span></div>
                <div class="py-3 flex justify-between"><span class="text-[#7D8C87]">Kategori</span><span class="font-semibold text-[#162420]">{{ $transaction->category?->nama_kategori ?? '-' }}</span></div>
                <div class="py-3 flex justify-between"><span class="text-[#7D8C87]">Keterangan</span><span class="font-semibold text-[#162420]">{{ $transaction->deskripsi }}</span></div>
                <div class="py-3 flex justify-between"><span class="text-[#7D8C87]">Sumber</span><span class="font-semibold uppercase text-[#4A5954]">{{ $transaction->sumber ?? 'web' }}</span></div>
            </div>
        </div>

        <div class="rounded-2xl bg-[#EBF7F3] border border-[#D1ECE3] p-4 flex items-center gap-3 mb-5">
            <span class="w-7 h-7 rounded-full bg-white text-[#0F7E62] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <div>
                <div class="text-xs font-bold text-[#162420]">Transaksi sudah tercatat</div>
                <div class="text-[11px] text-[#5B6B66]">Tersimpan di ruang usaha {{ $authUser->nama_usaha }}</div>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('transactions.index') }}" class="flex-1 text-center rounded-2xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3.5 transition">
                Kembali ke transaksi
            </a>
            @if($authUser->peran_akses === 'pemilik_umkm')
                <form method="POST" action="{{ route('transactions.destroy', $transaction->id_transaksi) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-2xl border border-[#F5D0CA] bg-[#FDF0EE] text-[#C94A38] text-sm font-semibold px-5 py-3.5 hover:bg-[#FBE2DE] transition">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
