<?php

namespace App\Http\Middleware;

use App\Services\TelegramInitDataValidator;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class TelegramWebAppAuth
{
    public function __construct(
        private readonly TelegramInitDataValidator $validator
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $initData = (string) $request->header('X-Telegram-Init-Data', '');
        $botToken = (string) (config('services.telegram.bot_token') ?? '');

        if ($initData === '' || $botToken === '' || !$this->validator->validate($initData, $botToken)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // TODO: parse initData->user, upsert local user, set as auth context.
        return $next($request);
    }
}

