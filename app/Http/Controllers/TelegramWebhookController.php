<?php

namespace App\Http\Controllers;

use App\Services\TelegramBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelegramWebhookController extends Controller
{
    public function __construct(
        private TelegramBotService $telegramBotService
    ) {}

    public function handleWebhook(Request $request): JsonResponse
    {
        $configuredSecret = trim((string) config('telegram.webhook_secret', ''));
        if ($configuredSecret !== '') {
            $headerSecret = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
            if (! hash_equals($configuredSecret, $headerSecret)) {
                return response()->json(['ok' => false, 'message' => 'Unauthorized webhook secret'], 401);
            }
        }

        $result = $this->telegramBotService->handleWebhookUpdate($request->all());

        return response()->json($result);
    }
}
