<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoKaskuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoKaskuSeeder::class);
    }

    public function test_web_login_and_dashboard_access(): void
    {
        $res = $this->post('/login', [
            'email' => 'pemilik@tokosejahtera.id',
            'password' => 'password123',
        ]);

        $res->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertOk()->assertSee('Rp24.850.000')->assertSee('Rp12.400.000');
    }

    public function test_rbac_restrictions_for_staff_and_consultant(): void
    {
        $staf = User::where('email', 'staf@tokosejahtera.id')->firstOrFail();
        $konsultan = User::where('email', 'konsultan@tokosejahtera.id')->firstOrFail();

        // Staf tidak boleh membatalkan transaksi atau ekspor laporan
        $this->actingAs($staf)
            ->postJson('/transactions/cancel-last')
            ->assertStatus(403);

        $this->actingAs($staf)
            ->getJson('/reports/export/pdf')
            ->assertStatus(403);

        // Konsultan tidak boleh mencatat transaksi atau mengelola kategori
        $this->actingAs($konsultan)
            ->postJson('/assistant/preview', ['message' => 'Masuk 100000 tes'])
            ->assertStatus(403);

        $this->actingAs($konsultan)
            ->postJson('/categories', ['nama_kategori' => 'Baru', 'jenis' => 'MASUK'])
            ->assertStatus(403);
    }
}
