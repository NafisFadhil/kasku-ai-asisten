<div class="rounded-2xl bg-white border border-[#E7ECEA] shadow-xs flex flex-col overflow-hidden" data-assistant-widget>
    {{-- Header --}}
    <div class="px-4 py-3.5 border-b border-[#EDF1EF] flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-[#0F7E62] text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m-6 4h6m-7 6l-2 2V5a2 2 0 012-2h8a2 2 0 012 2v14l-2-2H8z"/>
                </svg>
            </div>
            <div>
                <div class="text-sm font-bold text-[#162420] leading-tight">Asisten Kasku</div>
                <div class="flex items-center gap-1.5 text-[11px] text-[#667772]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#249B7B]"></span>
                    <span>Siap bantu usaha Anda</span>
                </div>
            </div>
        </div>
        <a href="{{ route('help.index') }}" class="text-[#81918C] hover:text-[#162420] p-1" title="Panduan Perintah">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"/>
            </svg>
        </a>
    </div>

    {{-- Chat Thread --}}
    <div class="p-4 space-y-3 max-h-[290px] overflow-y-auto bg-[#FAFBFB]/60" data-chat-thread>
        <div class="text-center text-[10px] font-semibold tracking-wider text-[#81918C] uppercase">Hari Ini</div>

        @foreach($chatMessages as $msg)
            @if($msg->sender === 'user')
                <div class="flex justify-end">
                    <div class="max-w-[85%] rounded-2xl rounded-br-md bg-[#EBF7F3] border border-[#D1ECE3] px-3.5 py-2.5 text-xs font-medium text-[#162420]">
                        {{ $msg->message }}
                    </div>
                </div>
            @else
                @if(!empty($msg->meta['type']) && $msg->meta['type'] === 'transaction_recorded')
                    <div class="flex justify-start">
                        <div class="max-w-[92%] rounded-2xl rounded-bl-md bg-white border border-[#E7ECEA] px-3.5 py-2.5 shadow-2xs flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#EBF7F3] text-[#0F7E62] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <div class="text-xs">
                                <div class="font-semibold text-[#162420]">
                                    {{ ($msg->meta['jenis'] ?? 'MASUK') === 'MASUK' ? 'Pemasukan' : 'Pengeluaran' }}
                                    Rp{{ number_format((float) ($msg->meta['nominal'] ?? 0), 0, ',', '.') }} tercatat.
                                </div>
                                <div class="text-[11px] text-[#667772] mt-0.5">
                                    {{ $msg->meta['deskripsi'] ?? '' }} · {{ $msg->meta['tanggal'] ?? '' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex justify-start">
                        <div class="max-w-[92%] rounded-2xl rounded-bl-md bg-[#F2F5F4] px-3.5 py-2.5 text-xs text-[#162420] whitespace-pre-line leading-relaxed">{{ $msg->message }}</div>
                    </div>
                @endif
            @endif
        @endforeach
    </div>

    {{-- Live Financial Mini Summary --}}
    <div class="px-4 py-3 border-t border-[#EDF1EF] space-y-2.5 bg-white">
        <div class="flex items-center justify-between text-[10px] font-semibold tracking-wider text-[#81918C] uppercase">
            <span>Ringkasan Keuangan</span>
            <span class="normal-case font-medium">{{ $period['month_label'] }}</span>
        </div>

        <a href="{{ route('reports.profit-loss') }}" class="block rounded-xl border border-[#E7ECEA] hover:border-[#D1ECE3] p-3 transition">
            <div class="flex items-center gap-1.5 text-xs font-semibold text-[#162420] mb-1">
                <span class="text-[#0F7E62]">&#9638;</span>
                Laba rugi
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="text-[#667772]">Laba bersih</span>
                <span data-mini-profit class="font-bold text-[#0F7E62] tabular-nums">Rp{{ number_format($ringkasan->labaBersih, 0, ',', '.') }}</span>
            </div>
        </a>

        <a href="{{ route('reports.balance-sheet') }}" class="block rounded-xl border border-[#E7ECEA] hover:border-[#D1ECE3] p-3 transition">
            <div class="flex items-center justify-between text-xs font-semibold text-[#162420] mb-1.5">
                <span class="flex items-center gap-1.5">
                    <span class="text-[#3B6FD8]">&#9638;</span>
                    Neraca
                </span>
                <span class="text-[#667772]">&rarr;</span>
            </div>
            <div class="flex items-center justify-between text-[11px] text-[#667772] tabular-nums">
                <span data-mini-aset>Aset Rp{{ number_format($ringkasan->neraca['aset_kas'] ?? 0, 0, ',', '.') }}</span>
                <span>Utang Rp0</span>
                <span data-mini-ekuitas>Ekuitas Rp{{ number_format($ringkasan->neraca['total_ekuitas'] ?? 0, 0, ',', '.') }}</span>
            </div>
        </a>

        {{-- Quick Chips --}}
        <div class="flex flex-wrap gap-1.5 pt-1">
            <button type="button" onclick="sendQuickCommand('Cek saldo')" class="rounded-full border border-[#DCE4E1] hover:border-[#0F7E62] hover:bg-[#EBF7F3] px-2.5 py-1 text-[11px] font-medium text-[#4A5954] transition">Cek saldo</button>
            <button type="button" onclick="sendQuickCommand('Laba rugi')" class="rounded-full border border-[#DCE4E1] hover:border-[#0F7E62] hover:bg-[#EBF7F3] px-2.5 py-1 text-[11px] font-medium text-[#4A5954] transition">Laba rugi</button>
            <button type="button" onclick="sendQuickCommand('Neraca')" class="rounded-full border border-[#DCE4E1] hover:border-[#0F7E62] hover:bg-[#EBF7F3] px-2.5 py-1 text-[11px] font-medium text-[#4A5954] transition">Neraca</button>
            @if($authUser->peran_akses === 'pemilik_umkm')
                <button type="button" onclick="sendQuickCommand('Batal')" class="rounded-full border border-[#DCE4E1] hover:border-[#C94A38] hover:bg-[#FDF0EE] px-2.5 py-1 text-[11px] font-medium text-[#4A5954] transition">Batal</button>
            @endif
        </div>

        {{-- Chat Input --}}
        <form onsubmit="submitAssistantMessage(event, this)" class="flex items-center gap-2 pt-1">
            <input
                type="text"
                name="message"
                required
                placeholder="Misal: Keluar 50000 beli kemasan"
                class="flex-1 min-w-0 rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2 text-xs text-[#162420] focus:border-[#0F7E62] focus:bg-white focus:outline-none"
            >
            <button type="submit" class="w-9 h-9 rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white flex items-center justify-center shrink-0 transition" title="Kirim">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </form>
        <div class="text-center text-[10px] text-[#81918C]">Nominal + masuk / keluar + keterangan</div>
    </div>
</div>
