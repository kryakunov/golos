<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class RecordsController
{
    public function index(Request $request): JsonResponse
    {
        // TODO: list speech records for current user
        return response()->json([
            'data' => [],
        ]);
    }

    public function show(string $record): JsonResponse
    {
        // TODO: return record details: audio url, transcript, highlights, analysis
        return response()->json([
            'id' => $record,
            'audio_url' => null,
            'transcript' => null,
            'analysis' => null,
        ]);
    }
}

