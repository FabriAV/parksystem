<?php

declare(strict_types=1);

namespace App\Libraries;

class TurnstileVerifier
{
    private const SITEVERIFY_URL =
        'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function verificar(?string $token, string $ip): bool
    {
        if (empty($token)) {
            return false;
        }

        $secretKey = (string) env('turnstile.secretKey', '');

        if ($secretKey === '') {
            log_message(
                'critical',
                'TurnstileVerifier: turnstile.secretKey no está configurada en .env'
            );
            return false;
        }

        try {
            $response = service('curlrequest', [
                'timeout' => 10,
                'connect_timeout' => 5,
                'http_errors' => false,
            ])->post(self::SITEVERIFY_URL, [
                'form_params' => [
                    'secret' => $secretKey,
                    'response' => $token,
                    'remoteip' => $ip,
                ],
            ]);
        } catch (\Throwable $e) {
            log_message(
                'error',
                'TurnstileVerifier: fallo al contactar Cloudflare: {message}',
                ['message' => $e->getMessage()]
            );
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }

        $result = json_decode($response->getBody(), true);

        return ($result['success'] ?? false) === true;
    }
}
