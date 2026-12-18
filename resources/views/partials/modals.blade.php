{{-- Modal: Catat Transaksi Lewat Chat -> Tinjau Transaksi -> Berhasil (Mockup 05, 06, Chat Draft) --}}
<div id="chatDraftModal" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-[1px] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#E7ECEA] shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <span class="text-[11px] font-bold tracking-wider text-[#0F7E62] uppercase">Kasku · Asisten Chat</span>
            <button type="button" onclick="closeModal('chatDraftModal')" class="rounded-lg border border-[#DCE4E1] px-3 py-1 text-xs font-medium text-[#4A5954] hover:bg-[#F6F8F7]">Tutup</button>
        </div>

        {{-- Step 1: Input / Contoh Pesan --}}
        <div id="chatDraftStepInput">
            <h3 class="text-lg font-bold text-[#162420] mb-1">Catat transaksi lewat chat</h3>
            <p class="text-xs text-[#667772] mb-4">Ketik pesan transaksi atau gunakan contoh yang sudah disiapkan.</p>

            <div class="space-y-3 mb-4">
                <input id="chatDraftInput" type="text" value="Keluar 50000 beli kemasan" class="w-full rounded-xl border border-[#D1ECE3] bg-[#EBF7F3] px-3.5 py-3 text-sm font-medium text-[#0F7E62] focus:outline-none focus:ring-2 focus:ring-[#0F7E62]/20">
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="document.getElementById('chatDraftInput').value='Keluar 50000 beli kemasan'" class="rounded-full bg-[#F6F8F7] border border-[#E7ECEA] px-2.5 py-1 text-[11px] text-[#4A5954]">Keluar 50000 beli kemasan</button>
                    <button type="button" onclick="document.getElementById('chatDraftInput').value='Masuk 350000 penjualan produk'" class="rounded-full bg-[#F6F8F7] border border-[#E7ECEA] px-2.5 py-1 text-[11px] text-[#4A5954]">Masuk 350000 penjualan produk</button>
                </div>
            </div>

            <div id="chatDraftError" class="hidden mb-3 rounded-xl bg-[#FDF0EE] border border-[#F5D0CA] px-3 py-2 text-xs text-[#C94A38]"></div>

            <button type="button" onclick="previewChatDraft()" class="w-full rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3 transition">
                Tinjau transaksi
            </button>
        </div>

        {{-- Step 2: Tinjau Transaksi (Mockup 05) --}}
        <div id="chatDraftStepReview" class="hidden">
            <h3 class="text-lg font-bold text-[#162420] mb-1">Sudah sesuai?</h3>
            <p class="text-xs text-[#667772] mb-4">Periksa transaksi dari pesan Anda sebelum disimpan.</p>

            <div class="rounded-2xl bg-[#EBF7F3] border border-[#D1ECE3] p-3.5 mb-3">
                <div class="text-[10px] font-bold tracking-wider text-[#0F7E62] uppercase mb-1">Dari Chat Anda</div>
                <div id="reviewRawText" class="text-sm font-semibold text-[#162420]"></div>
            </div>

            <div class="rounded-2xl border border-[#E7ECEA] p-4 mb-3">
                <div id="reviewJenisLabel" class="text-xs text-[#667772] mb-1"></div>
                <div id="reviewNominal" class="text-2xl font-bold tabular-nums mb-1"></div>
                <div id="reviewBadge" class="text-xs font-medium"></div>
            </div>

            <div class="rounded-2xl border border-[#E7ECEA] divide-y divide-[#EDF1EF] text-xs mb-4">
                <div class="flex justify-between px-4 py-2.5"><span class="text-[#667772]">Tanggal</span><span id="reviewTanggal" class="font-semibold text-[#162420]"></span></div>
                <div class="flex justify-between px-4 py-2.5"><span class="text-[#667772]">Kategori</span><span id="reviewKategori" class="font-semibold text-[#162420]"></span></div>
                <div class="flex justify-between px-4 py-2.5"><span class="text-[#667772]">Keterangan</span><span id="reviewKeterangan" class="font-semibold text-[#162420]"></span></div>
                <div class="flex justify-between px-4 py-2.5"><span class="text-[#667772]">Ruang usaha</span><span class="font-semibold text-[#162420]">{{ $authUser->nama_usaha }}</span></div>
            </div>

            <div class="flex gap-2">
                <button type="button" onclick="showChatDraftStep('input')" class="w-1/3 rounded-xl border border-[#DCE4E1] text-xs font-semibold text-[#4A5954] py-3">Ubah</button>
                <button type="button" onclick="confirmChatDraft()" class="w-2/3 rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3 transition">Simpan transaksi</button>
            </div>
        </div>

        {{-- Step 3: Transaksi Berhasil (Mockup 06) --}}
        <div id="chatDraftStepSuccess" class="hidden text-center">
            <div class="w-12 h-12 rounded-full bg-[#EBF7F3] text-[#0F7E62] flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-[#162420] mb-1">Transaksi berhasil!</h3>
            <p class="text-xs text-[#667772] mb-4">Catatan keuangan Anda sudah tersimpan dan saldo diperbarui.</p>

            <div class="rounded-2xl border border-[#E7ECEA] p-4 text-left mb-4">
                <div id="successDesc" class="text-xs font-semibold text-[#162420]"></div>
                <div id="successNominal" class="text-2xl font-bold tabular-nums my-1"></div>
                <div id="successMeta" class="text-[11px] text-[#667772]"></div>
            </div>

            <button type="button" onclick="window.location.reload()" class="w-full rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3 transition">Selesai & Muat Ulang</button>
        </div>
    </div>
</div>

{{-- Modal: Tambah Transaksi Manual (Web Form) --}}
<div id="webTransactionModal" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-[1px] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#E7ECEA] shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-[#162420]">Tambah Transaksi</h3>
            <button type="button" onclick="closeModal('webTransactionModal')" class="rounded-lg border border-[#DCE4E1] px-3 py-1 text-xs font-medium text-[#4A5954]">Tutup</button>
        </div>
        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#4A5954] mb-1">Jenis</label>
                    <select name="jenis" required class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2.5 text-sm">
                        <option value="MASUK">Pemasukan (Masuk)</option>
                        <option value="KELUAR">Pengeluaran (Keluar)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#4A5954] mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ now('Asia/Jakarta')->toDateString() }}" required class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4A5954] mb-1">Kategori</label>
                <select name="id_kategori" required class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2.5 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id_kategori }}">[{{ $cat->jenis }}] {{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4A5954] mb-1">Nominal (Rp)</label>
                <input type="number" name="nominal" min="1" step="1" required placeholder="50000" class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4A5954] mb-1">Keterangan</label>
                <input type="text" name="deskripsi" maxlength="255" required placeholder="Misal: Beli kemasan produk" class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3 transition">Simpan Transaksi</button>
        </form>
    </div>
</div>

{{-- Modal: Pratinjau Ekspor PDF / Excel / CSV (Mockup PDF Preview & 09) --}}
<div id="pdfPreviewModal" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-[1px] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#E7ECEA] shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <span class="text-[11px] font-bold tracking-wider text-[#0F7E62] uppercase">Kasku · Ekspor Laporan</span>
            <button type="button" onclick="closeModal('pdfPreviewModal')" class="rounded-lg border border-[#DCE4E1] px-3 py-1 text-xs font-medium text-[#4A5954]">Tutup</button>
        </div>

        <h3 class="text-xl font-bold text-[#162420] mb-0.5">Pratinjau ekspor PDF</h3>
        <p class="text-xs text-[#667772] mb-4">{{ $authUser->nama_usaha }} · {{ $period['month_label'] }}</p>

        <div class="rounded-2xl border border-[#E7ECEA] p-4 space-y-3 text-xs mb-5">
            <div>
                <div class="font-bold text-[#162420]">kasku / Ringkasan keuangan</div>
                <div class="text-[11px] text-[#667772]">Periode {{ $period['label'] }}</div>
            </div>
            <div class="border-t border-[#EDF1EF] pt-3 space-y-2 tabular-nums">
                <div class="flex justify-between"><span class="text-[#667772]">Total pemasukan</span><span class="font-semibold text-[#162420]">Rp{{ number_format($ringkasan->totalMasuk, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span class="text-[#667772]">Total pengeluaran</span><span class="font-semibold text-[#162420]">Rp{{ number_format($ringkasan->totalKeluar, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span class="text-[#667772]">Laba bersih / saldo kas</span><span class="font-bold text-[#0F7E62]">Rp{{ number_format($ringkasan->labaBersih, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span class="text-[#667772]">Aset = Kewajiban + Ekuitas</span><span class="font-semibold text-[#162420]">Rp{{ number_format($ringkasan->neraca['aset_kas'] ?? 0, 0, ',', '.') }} = Rp0 + Rp{{ number_format($ringkasan->neraca['total_ekuitas'] ?? 0, 0, ',', '.') }}</span></div>
            </div>
        </div>

        @php
            $exportParams = ['preset' => $period['preset'] ?? 'bulan_ini', 'start' => request('start'), 'end' => request('end')];
        @endphp
        <div class="space-y-2">
            <a href="{{ route('reports.export', array_merge(['format' => 'pdf'], $exportParams)) }}" class="block w-full text-center rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-sm font-semibold py-3 transition">
                Unduh Laporan PDF
            </a>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('reports.export', array_merge(['format' => 'xlsx'], $exportParams)) }}" class="block text-center rounded-xl border border-[#D1ECE3] bg-[#EBF7F3] hover:bg-[#D1ECE3] text-[#0F7E62] text-xs font-semibold py-2.5 transition">
                    Unduh Excel (.xlsx)
                </a>
                <a href="{{ route('reports.export', array_merge(['format' => 'csv'], $exportParams)) }}" class="block text-center rounded-xl border border-[#DCE4E1] bg-white hover:bg-[#F6F8F7] text-[#4A5954] text-xs font-semibold py-2.5 transition">
                    Unduh CSV
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function openModal(id) {
        document.getElementById(id)?.classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id)?.classList.add('hidden');
    }

    function openChatDraftModal(presetText = null) {
        if (presetText) {
            document.getElementById('chatDraftInput').value = presetText;
        }
        showChatDraftStep('input');
        openModal('chatDraftModal');
    }

    function openPdfPreviewModal() {
        openModal('pdfPreviewModal');
    }

    function showChatDraftStep(step) {
        document.getElementById('chatDraftStepInput').classList.toggle('hidden', step !== 'input');
        document.getElementById('chatDraftStepReview').classList.toggle('hidden', step !== 'review');
        document.getElementById('chatDraftStepSuccess').classList.toggle('hidden', step !== 'success');
    }

    async function previewChatDraft() {
        const msg = document.getElementById('chatDraftInput').value.trim();
        const errBox = document.getElementById('chatDraftError');
        errBox.classList.add('hidden');

        const res = await fetch('{{ route('assistant.preview') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ message: msg })
        });
        const data = await res.json();

        if (!res.ok || !data.ok) {
            errBox.textContent = data.message || 'Format pesan tidak valid.';
            errBox.classList.remove('hidden');
            return;
        }

        const p = data.preview;
        document.getElementById('reviewRawText').textContent = p.raw_text;
        document.getElementById('reviewJenisLabel').textContent = p.jenis_label;
        const nomEl = document.getElementById('reviewNominal');
        nomEl.textContent = p.nominal_formatted;
        nomEl.className = 'text-2xl font-bold tabular-nums mb-1 ' + (p.jenis === 'MASUK' ? 'text-[#0F7E62]' : 'text-[#C94A38]');
        const badgeEl = document.getElementById('reviewBadge');
        badgeEl.textContent = p.badge_label;
        badgeEl.className = 'text-xs font-medium ' + (p.jenis === 'MASUK' ? 'text-[#0F7E62]' : 'text-[#C94A38]');

        document.getElementById('reviewTanggal').textContent = p.tanggal_formatted;
        document.getElementById('reviewKategori').textContent = p.nama_kategori;
        document.getElementById('reviewKeterangan').textContent = p.keterangan;
        showChatDraftStep('review');
    }

    async function confirmChatDraft() {
        const msg = document.getElementById('chatDraftInput').value.trim();
        const res = await fetch('{{ route('assistant.message') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ message: msg })
        });
        const data = await res.json();
        if (data.ok && data.meta) {
            const sign = data.meta.jenis === 'MASUK' ? '+' : '-';
            document.getElementById('successDesc').textContent = data.meta.deskripsi || '';
            const sn = document.getElementById('successNominal');
            sn.textContent = sign + formatRupiahClient(data.meta.nominal || 0);
            sn.className = 'text-2xl font-bold tabular-nums my-1 ' + (data.meta.jenis === 'MASUK' ? 'text-[#0F7E62]' : 'text-[#C94A38]');
            document.getElementById('successMeta').textContent = (data.meta.kategori || '') + ' · ' + (data.meta.tanggal || '');
            showChatDraftStep('success');
        }
    }

    function formatRupiahClient(val) {
        const num = Math.round(Number(val) || 0);
        const prefix = num < 0 ? '-Rp' : 'Rp';
        return prefix + Math.abs(num).toLocaleString('id-ID');
    }

    async function sendQuickCommand(cmd) {
        await dispatchAssistantMessage(cmd);
    }

    async function submitAssistantMessage(e, form) {
        e.preventDefault();
        const input = form.querySelector('input[name="message"]');
        const text = input.value.trim();
        if (!text) return;
        input.value = '';
        await dispatchAssistantMessage(text);
    }

    async function dispatchAssistantMessage(text) {
        appendBubble('user', text);

        const res = await fetch('{{ route('assistant.message') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ message: text })
        });

        const data = await res.json();
        appendBubble('bot', data.reply || 'Terjadi kesalahan.', data.meta || null);

        if (data.summary) {
            document.querySelectorAll('[data-kpi-income]').forEach(el => el.textContent = formatRupiahClient(data.summary.total_masuk));
            document.querySelectorAll('[data-kpi-expense]').forEach(el => el.textContent = formatRupiahClient(data.summary.total_keluar));
            document.querySelectorAll('[data-kpi-balance]').forEach(el => el.textContent = formatRupiahClient(data.summary.saldo_akhir));
            document.querySelectorAll('[data-mini-profit]').forEach(el => el.textContent = formatRupiahClient(data.summary.laba_bersih));
            if (data.summary.neraca) {
                document.querySelectorAll('[data-mini-aset]').forEach(el => el.textContent = 'Aset ' + formatRupiahClient(data.summary.neraca.aset_kas));
                document.querySelectorAll('[data-mini-ekuitas]').forEach(el => el.textContent = 'Ekuitas ' + formatRupiahClient(data.summary.neraca.total_ekuitas));
            }
        }
    }

    function appendBubble(sender, text, meta = null) {
        document.querySelectorAll('[data-chat-thread]').forEach(thread => {
            const wrap = document.createElement('div');
            if (sender === 'user') {
                wrap.className = 'flex justify-end';
                const b = document.createElement('div');
                b.className = 'max-w-[85%] rounded-2xl rounded-br-md bg-[#EBF7F3] border border-[#D1ECE3] px-3.5 py-2.5 text-xs font-medium text-[#162420]';
                b.textContent = text;
                wrap.appendChild(b);
            } else if (meta && meta.type === 'transaction_recorded') {
                wrap.className = 'flex justify-start';
                const card = document.createElement('div');
                card.className = 'max-w-[92%] rounded-2xl rounded-bl-md bg-white border border-[#E7ECEA] px-3.5 py-2.5 shadow-2xs flex items-start gap-2.5';
                const jenisText = meta.jenis === 'MASUK' ? 'Pemasukan' : 'Pengeluaran';
                card.innerHTML = `<span class="w-5 h-5 rounded-full bg-[#EBF7F3] text-[#0F7E62] flex items-center justify-center shrink-0 mt-0.5"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>`;
                const info = document.createElement('div');
                info.className = 'text-xs';
                const title = document.createElement('div');
                title.className = 'font-semibold text-[#162420]';
                title.textContent = `${jenisText} ${formatRupiahClient(meta.nominal)} tercatat.`;
                const sub = document.createElement('div');
                sub.className = 'text-[11px] text-[#667772] mt-0.5';
                sub.textContent = `${meta.deskripsi} · ${meta.tanggal}`;
                info.appendChild(title);
                info.appendChild(sub);
                card.appendChild(info);
                wrap.appendChild(card);
            } else {
                wrap.className = 'flex justify-start';
                const b = document.createElement('div');
                b.className = 'max-w-[92%] rounded-2xl rounded-bl-md bg-[#F2F5F4] px-3.5 py-2.5 text-xs text-[#162420] whitespace-pre-line leading-relaxed';
                b.textContent = text;
                wrap.appendChild(b);
            }
            thread.appendChild(wrap);
            thread.scrollTop = thread.scrollHeight;
        });
    }
</script>
