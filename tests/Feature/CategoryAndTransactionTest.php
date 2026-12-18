<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\DemoKaskuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryAndTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoKaskuSeeder::class);
    }

    public function test_category_crud_and_linked_transaction_protection(): void
    {
        $owner = User::where('email', 'pemilik@tokosejahtera.id')->firstOrFail();

        // Tambah kategori baru
        $this->actingAs($owner)
            ->post('/categories', ['nama_kategori' => 'Peralatan Toko', 'jenis' => 'KELUAR'])
            ->assertRedirect('/categories');

        $cat = Category::where('nama_kategori', 'Peralatan Toko')->firstOrFail();

        // Hapus kategori kosong berhasil
        $this->actingAs($owner)
            ->delete("/categories/{$cat->id_kategori}")
            ->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id_kategori' => $cat->id_kategori]);

        // Kategori yang masih punya transaksi tidak boleh dihapus
        $usedCat = Category::where('nama_kategori', 'Penjualan')->firstOrFail();
        $this->actingAs($owner)
            ->delete("/categories/{$usedCat->id_kategori}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id_kategori' => $usedCat->id_kategori]);
    }

    public function test_web_chat_records_and_cancels_transaction_updating_balance(): void
    {
        $owner = User::where('email', 'pemilik@tokosejahtera.id')->firstOrFail();

        $res = $this->actingAs($owner)->postJson('/assistant/message', [
            'message' => 'Keluar 50000 beli kemasan',
        ]);

        $res->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('summary.total_keluar', 12500000)
            ->assertJsonPath('summary.saldo_akhir', 12350000);

        // Batalkan transaksi terakhir -> saldo kembali ke 12.400.000
        $cancel = $this->actingAs($owner)->postJson('/assistant/message', [
            'message' => 'Batal',
        ]);

        $cancel->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('summary.saldo_akhir', 12400000);
    }
}
