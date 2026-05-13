<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class TelegramWebhookController
{
    public function handle(Request $request): Response
    {
        // TODO:
        // - verify secret header (X-Telegram-Bot-Api-Secret-Token) matches TELEGRAM_WEBHOOK_SECRET
        // - handle /start: register user and send Mini App button
        // - handle voice/video_note: enqueue transcribe/analyze jobs
        // - handle daily topic generator & reminders
        return response('OK', 200);
    }
}

