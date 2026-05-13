<?php

namespace App\Services;

final class TelegramInitDataValidator
{
    /**
     * Validates initData received from Telegram WebApp.
     *
     * @see https://core.telegram.org/bots/webapps#validating-data-received-via-the-mini-app
     */
    public function validate(string $initData, string $botToken): bool
    {
        parse_str($initData, $params);

        if (!isset($params['hash']) || !is_string($params['hash'])) {
            return false;
        }

        $hash = $params['hash'];
        unset($params['hash']);

        ksort($params);

        $dataCheckStringParts = [];
        foreach ($params as $k => $v) {
            if (is_array($v)) {
                // Telegram sends "user" as JSON string, but be defensive.
                $v = json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
            $dataCheckStringParts[] = $k . '=' . $v;
        }
        $dataCheckString = implode("\n", $dataCheckStringParts);

        $secretKey = hash_hmac('sha256', $botToken, 'WebAppData', true);
        $calculated = hash_hmac('sha256', $dataCheckString, $secretKey);

        return hash_equals($calculated, $hash);
    }
}

