<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $url = config('services.flowise.url');
        abort_unless($url, 503);

        $response = Http::timeout(15)->post($url, ['question' => $data['message']]);

        return response()->json($response->json());
    }
}
