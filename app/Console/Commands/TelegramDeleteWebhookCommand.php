<?php

namespace App\Console\Commands;

use App\Services\TelegramBotService;
use Illuminate\Console\Command;

class TelegramDeleteWebhookCommand extends Command
{
    protected $signature = 'telegram:delete-webhook';
    protected $description = 'Menghapus Webhook Telegram agar bot dapat dijalankan dalam mode polling lokal';

    public function handle(TelegramBotService $botService): int
    {
        $res = $botService->deleteWebhook();
        if (! empty($res['ok'])) {
            $this->info('Webhook Telegram berhasil dihapus.');
            return self::SUCCESS;
        }

        $this->error('Gagal menghapus webhook: ' . ($res['description'] ?? 'Unknown error'));
        return self::FAILURE;
    }
}
