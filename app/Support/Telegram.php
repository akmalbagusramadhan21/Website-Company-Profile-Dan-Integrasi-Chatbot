<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Telegram
{
    public static function send(string $text, ?string $photoPath = null): void
    {
        $token  = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            return;
        }

        try {
            $base = "https://api.telegram.org/bot{$token}";

            if ($photoPath && is_file($photoPath)) {
                $response = Http::attach('photo', fopen($photoPath, 'r'), basename($photoPath))
                    ->post("{$base}/sendPhoto", ['chat_id' => $chatId, 'caption' => $text]);

                if ($response->successful()) {
                    return;
                }
            }

            Http::get("{$base}/sendMessage", ['chat_id' => $chatId, 'text' => $text]);
        } catch (\Throwable $e) {
            Log::error('Telegram Error: '.$e->getMessage());
        }
    }
}
