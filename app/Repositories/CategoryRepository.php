<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    public function findByUserId(int $userId, ?string $jenis = null): Collection
    {
        $query = Category::where('id_user', $userId);

        if ($jenis !== null && $jenis !== '') {
            $query->where('jenis', strtoupper($jenis));
        }

        return $query->orderBy('jenis')->orderBy('nama_kategori')->get();
    }

    public function findByIdAndUser(int $id, int $userId): ?Category
    {
        return Category::where('id_kategori', $id)
            ->where('id_user', $userId)
            ->first();
    }

    public function findOrDefault(int $userId, string $keterangan, string $jenis): Category
    {
        $jenis = strtoupper($jenis);
        $ket = strtolower($keterangan);

        $categories = $this->findByUserId($userId, $jenis);

        $keywordMap = $jenis === 'MASUK'
            ? [
                'Penjualan Online' => ['online', 'shopee', 'tokped', 'tokopedia', 'lazada', 'tiktok', 'gojek', 'grab', 'wa', 'whatsapp'],
                'Penjualan' => ['jual', 'penjualan', 'produk', 'toko', 'laku', 'order', 'pesanan', 'pelanggan'],
                'Pendapatan Lainnya' => ['bonus', 'komisi', 'bunga', 'lain'],
            ]
            : [
                'Bahan Baku & Kemasan' => ['bahan', 'baku', 'kemasan', 'plastik', 'kardus', 'dus', 'botol', 'tepung', 'gula', 'kopi', 'stok'],
                'Sewa Tempat Usaha' => ['sewa', 'kontrak', 'ruko', 'kios', 'lapak', 'tempat'],
                'Listrik & Air' => ['listrik', 'pln', 'air', 'pdam', 'token', 'internet', 'wifi', 'kuota'],
                'Operasional' => ['kirim', 'pengiriman', 'ongkir', 'kurir', 'bensin', 'transport', 'gaji', 'operasional', 'iklan'],
            ];

        foreach ($keywordMap as $targetName => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($ket, $kw)) {
                    $matched = $categories->first(fn (Category $c) => strcasecmp($c->nama_kategori, $targetName) === 0);
                    if ($matched !== null) {
                        return $matched;
                    }
                }
            }
        }

        if ($categories->isNotEmpty()) {
            $fallbackName = $jenis === 'MASUK' ? 'Penjualan' : 'Operasional';
            return $categories->first(fn (Category $c) => strcasecmp($c->nama_kategori, $fallbackName) === 0)
                ?? $categories->first();
        }

        return Category::create([
            'id_user' => $userId,
            'nama_kategori' => $jenis === 'MASUK' ? 'Penjualan' : 'Operasional',
            'jenis' => $jenis,
        ]);
    }

    public function existsByName(int $userId, string $nama, string $jenis, ?int $excludeId = null): bool
    {
        $query = Category::where('id_user', $userId)
            ->whereRaw('LOWER(nama_kategori) = ?', [strtolower(trim($nama))])
            ->where('jenis', strtoupper($jenis));

        if ($excludeId !== null) {
            $query->where('id_kategori', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function hasLinkedTransactions(int $id): bool
    {
        $category = Category::find($id);
        return $category ? $category->transactions()->exists() : false;
    }

    public function save(Category $category): bool
    {
        return $category->save();
    }

    public function delete(int $id): bool
    {
        return Category::where('id_kategori', $id)->delete() > 0;
    }
}
