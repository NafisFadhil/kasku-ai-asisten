<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

class CategoryService
{
    public function __construct(
        private CategoryRepository $categoryRepo
    ) {}

    public function getCategoriesByUser(int $workspaceUserId, ?string $jenis = null): Collection
    {
        return $this->categoryRepo->findByUserId($workspaceUserId, $jenis);
    }

    public function createCategory(int $workspaceUserId, array $data): Category
    {
        $nama = trim((string) ($data['nama_kategori'] ?? ''));
        $jenis = strtoupper(trim((string) ($data['jenis'] ?? '')));

        if ($nama === '' || ! in_array($jenis, ['MASUK', 'KELUAR'], true)) {
            throw new InvalidArgumentException('Nama kategori dan jenis (MASUK/KELUAR) wajib diisi dengan benar.');
        }

        if ($this->categoryRepo->existsByName($workspaceUserId, $nama, $jenis)) {
            throw new InvalidArgumentException("Kategori \"{$nama}\" sudah terdaftar untuk jenis {$jenis}.");
        }

        $category = new Category([
            'id_user' => $workspaceUserId,
            'nama_kategori' => $nama,
            'jenis' => $jenis,
        ]);

        $this->categoryRepo->save($category);

        return $category;
    }

    public function updateCategory(int $id, int $workspaceUserId, array $data): Category
    {
        $category = $this->categoryRepo->findByIdAndUser($id, $workspaceUserId);
        if ($category === null) {
            throw new InvalidArgumentException('Kategori tidak ditemukan pada ruang usaha Anda.');
        }

        $nama = trim((string) ($data['nama_kategori'] ?? $category->nama_kategori));
        $jenis = strtoupper(trim((string) ($data['jenis'] ?? $category->jenis)));

        if ($nama === '' || ! in_array($jenis, ['MASUK', 'KELUAR'], true)) {
            throw new InvalidArgumentException('Nama kategori dan jenis wajib valid.');
        }

        if ($this->categoryRepo->existsByName($workspaceUserId, $nama, $jenis, $id)) {
            throw new InvalidArgumentException("Kategori \"{$nama}\" sudah ada.");
        }

        $category->nama_kategori = $nama;
        $category->jenis = $jenis;
        $this->categoryRepo->save($category);

        return $category;
    }

    public function deleteCategory(int $id, int $workspaceUserId): bool
    {
        $category = $this->categoryRepo->findByIdAndUser($id, $workspaceUserId);
        if ($category === null) {
            throw new InvalidArgumentException('Kategori tidak ditemukan pada ruang usaha Anda.');
        }

        if ($this->categoryRepo->hasLinkedTransactions($id)) {
            throw new InvalidArgumentException('Kategori tidak dapat dihapus karena masih digunakan oleh transaksi aktif.');
        }

        return $this->categoryRepo->delete($id);
    }
}
