@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-bold text-[#162420]">Kategori Transaksi</h1>
            <p class="text-sm text-[#667772]">Kelola pos pemasukan dan pengeluaran {{ $authUser->nama_usaha }}.</p>
        </div>
        @if(in_array($authUser->peran_akses, ['pemilik_umkm', 'staf_keuangan'], true))
            <button type="button" onclick="openModal('createCategoryModal')" class="rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white text-xs font-semibold px-4 py-2.5 transition">
                + Tambah Kategori
            </button>
        @endif
    </div>

    <div class="flex gap-2 mb-4">
        <a href="{{ route('categories.index') }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold {{ !$jenisFilter ? 'bg-[#0F7E62] text-white' : 'bg-white border border-[#E7ECEA] text-[#4A5954]' }}">Semua</a>
        <a href="{{ route('categories.index', ['jenis' => 'MASUK']) }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold {{ $jenisFilter === 'MASUK' ? 'bg-[#0F7E62] text-white' : 'bg-white border border-[#E7ECEA] text-[#4A5954]' }}">Pemasukan</a>
        <a href="{{ route('categories.index', ['jenis' => 'KELUAR']) }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold {{ $jenisFilter === 'KELUAR' ? 'bg-[#0F7E62] text-white' : 'bg-white border border-[#E7ECEA] text-[#4A5954]' }}">Pengeluaran</a>
    </div>

    <div class="rounded-2xl bg-white border border-[#E7ECEA] shadow-xs overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-[#EDF1EF] text-[11px] font-semibold text-[#7D8C87]">
                    <th class="px-5 py-3">Nama Kategori</th>
                    <th class="px-5 py-3">Jenis</th>
                    <th class="px-5 py-3">Jumlah Transaksi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EDF1EF] text-xs">
                @forelse($categoryList as $cat)
                    @php $isMasuk = $cat->jenis === 'MASUK'; @endphp
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-[#162420]">{{ $cat->nama_kategori }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $isMasuk ? 'bg-[#EBF7F3] text-[#0F7E62]' : 'bg-[#FDF0EE] text-[#C94A38]' }}">
                                {{ $isMasuk ? 'MASUK' : 'KELUAR' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-[#667772]">{{ $cat->transactions_count }} transaksi</td>
                        <td class="px-5 py-3.5 text-right">
                            @if(in_array($authUser->peran_akses, ['pemilik_umkm', 'staf_keuangan'], true))
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" onclick="openEditCategoryModal({{ $cat->id_kategori }}, @js($cat->nama_kategori), '{{ $cat->jenis }}')" class="text-[#0F7E62] font-semibold hover:underline">Ubah</button>
                                    <form method="POST" action="{{ route('categories.destroy', $cat->id_kategori) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#C94A38] font-semibold hover:underline">Hapus</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-[#81918C]">Hanya baca</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-[#7D8C87]">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Tambah Kategori --}}
    <div id="createCategoryModal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#E7ECEA] w-full max-w-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold">Tambah Kategori</h3>
                <button type="button" onclick="closeModal('createCategoryModal')" class="text-xs text-[#667772]">Tutup</button>
            </div>
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" required class="w-full rounded-xl border border-[#DCE4E1] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Jenis</label>
                    <select name="jenis" required class="w-full rounded-xl border border-[#DCE4E1] px-3 py-2 text-sm">
                        <option value="MASUK">Pemasukan (MASUK)</option>
                        <option value="KELUAR">Pengeluaran (KELUAR)</option>
                    </select>
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#0F7E62] text-white text-sm font-semibold py-2.5">Simpan</button>
            </form>
        </div>
    </div>

    {{-- Modal Edit Kategori --}}
    <div id="editCategoryModal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#E7ECEA] w-full max-w-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold">Ubah Kategori</h3>
                <button type="button" onclick="closeModal('editCategoryModal')" class="text-xs text-[#667772]">Tutup</button>
            </div>
            <form id="editCategoryForm" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Kategori</label>
                    <input id="editCatName" type="text" name="nama_kategori" required class="w-full rounded-xl border border-[#DCE4E1] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Jenis</label>
                    <select id="editCatJenis" name="jenis" required class="w-full rounded-xl border border-[#DCE4E1] px-3 py-2 text-sm">
                        <option value="MASUK">Pemasukan (MASUK)</option>
                        <option value="KELUAR">Pengeluaran (KELUAR)</option>
                    </select>
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#0F7E62] text-white text-sm font-semibold py-2.5">Perbarui</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditCategoryModal(id, nama, jenis) {
        document.getElementById('editCategoryForm').action = `/categories/${id}`;
        document.getElementById('editCatName').value = nama;
        document.getElementById('editCatJenis').value = jenis;
        openModal('editCategoryModal');
    }
</script>
@endpush
