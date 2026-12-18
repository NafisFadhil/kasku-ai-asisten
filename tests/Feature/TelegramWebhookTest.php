<?php

namespace Tests\Feature;

use Database\Seeders\DemoKaskuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoKaskuSeeder::class);
        Http::fake();
    }

    public function test_telegram_webhook_processes_transaction_and_commands(): void
    {
        // Pemilik terdaftar dengan chat_id 100100100
        $res = $this->postJson('/api/webhook/telegram', [
            'update_id' => 1,
            'message' => [
                'chat' => ['id' => 100100100],
                'text' => 'Keluar 50000 beli kemasan',
            ],
        ]);

        $res->assertOk()->assertJsonPath('ok', true);
        $this->assertStringContainsString('Pengeluaran Rp50.000 tercatat', $res->json('reply'));
        $this->assertStringContainsString('Rp12.350.000', $res->json('reply'));

        // Staf (100100101) mencoba perintah Batal -> ditolak
        $stafCancel = $this->postJson('/api/webhook/telegram', [
            'update_id' => 2,
            'message' => [
                'chat' => ['id' => 100100101],
                'text' => 'Batal',
            ],
        ]);

        $stafCancel->assertOk()->assertJsonPath('ok', false);
        $this->assertStringContainsString('Hanya Pemilik UMKM', $stafCancel->json('reply'));
    }

    public function test_unregistered_chat_id_can_link_via_hubungkan_command(): void
    {
        $res = $this->postJson('/api/webhook/telegram', [
            'update_id' => 3,
            'message' => [
                'chat' => ['id' => 999888777],
                'text' => '/hubungkan pemilik@tokosejahtera.id',
            ],
        ]);

        $res->assertOk()->assertJsonPath('ok', true);
        $this->assertDatabaseHas('users', [
            'email' => 'pemilik@tokosejahtera.id',
            'chat_id' => '999888777',
        ]);
    }
}
