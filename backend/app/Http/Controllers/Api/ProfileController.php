<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;

final class ProfileController
{
    public function show(): JsonResponse
    {
        // TODO: return real user profile once initData parsing + User model exist.
        return response()->json([
            'user' => [
                'id' => null,
                'telegram_id' => null,
                'name' => null,
            ],
            'stats' => [
                'speech_score' => null,
                'parasite_words' => [],
            ],
        ]);
    }
}

