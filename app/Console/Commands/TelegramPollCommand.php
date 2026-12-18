<?php

namespace App\Console\Commands;

use App\Services\TelegramBotService;
use Illuminate\Console\Command;

class TelegramPollCommand extends Command
{
    protected $signature = 'telegram:poll {--once : Ambil update satu kali lalu berhenti}';
    protected $description = 'Menjalankan bot Telegram Kasku dalam mode long-polling (cocok untuk demo lokal tanpa ngrok)';

    public function handle(TelegramBotService $botService): int
    {
        if (! $botService->isConfigured()) {
            $this->error('TELEGRAM_BOT_TOKEN belum diisi pada file .env');
            $this->line('Isi token dari @BotFather ke .env lalu jalankan ulang perintah ini.');
            return self::FAILURE;
        }

        $this->info('Menghapus webhook aktif (jika ada) agar long-polling dapat berjalan...');
        $botService->deleteWebhook();
        $this->info('Bot Telegram Kasku aktif (mode polling). Tekan Ctrl+C untuk berhenti.');

        $offset = 0;
        do {
            $res = $botService->getUpdates($offset, 20);
            if (! empty($res['ok']) && ! empty($res['result'])) {
                foreach ($res['result'] as $update) {
                    $offset = ((int) $update['update_id']) + 1;
                    $chatId = $update['message']['chat']['id'] ?? '-';
                    $text = $update['message']['text'] ?? '';
                    $this->line("[Chat {$chatId}] -> {$text}");
                    $botService->handleWebhookUpdate($update);
                }
            }
        } while (! $this->option('once'));

        return self::SUCCESS;
    }
}
