<?php

namespace App\Console\Commands;

use App\Services\TelegramBotService;
use Illuminate\Console\Command;

class TelegramSetWebhookCommand extends Command
{
    protected $signature = 'telegram:set-webhook {url : URL HTTPS publik endpoint webhook, mis. https://domain.com/api/webhook/telegram}';
    protected $description = 'Mendaftarkan URL Webhook ke Telegram Bot API';

    public function handle(TelegramBotService $botService): int
    {
        $url = $this->argument('url');
        $secret = config('telegram.webhook_secret');
        $res = $botService->setWebhook($url, $secret ?: null);

        if (! empty($res['ok'])) {
            $this->info('Webhook Telegram berhasil didaftarkan: ' . $url);
            return self::SUCCESS;
        }

        $this->error('Gagal mendaftarkan webhook: ' . ($res['description'] ?? 'Unknown error'));
        return self::FAILURE;
    }
}
