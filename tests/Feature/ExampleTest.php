<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DemoKaskuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login_and_all_authenticated_pages_render_cleanly(): void
    {
        $this->seed(DemoKaskuSeeder::class);

        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Masuk ke ruang usaha');

        $owner = User::where('email', 'pemilik@tokosejahtera.id')->firstOrFail();
        $firstTx = Transaction::firstOrFail();

        $pages = [
            '/dashboard',
            '/transactions',
            '/transactions/' . $firstTx->id_transaksi,
            '/reports/profit-loss',
            '/reports/balance-sheet',
            '/categories',
            '/assistant',
            '/settings',
            '/help',
        ];

        foreach ($pages as $url) {
            $this->actingAs($owner)
                ->get($url)
                ->assertOk();
        }
    }
}
