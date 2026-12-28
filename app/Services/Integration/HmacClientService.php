<?php

namespace App\Services\Integration;

use App\Enums\Integration\IntegrationSystem;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class HmacClientService
{
    public function send(
        IntegrationSystem $destinationSystem,
        string $method,
        string $endpoint,
        array $payload,
        ?string $idempotencyKey = null
    ): Response {

        $system = $destinationSystem->value;

        $clientId = config("hmac.outbound.$system.client_id");
        [$keyId, $secret] = explode(':', config("hmac.outbound.$system.keys"), 2);
        $url = config("hmac.outbound.$system.url");

        $method = strtoupper($method);

        $url = $url . $endpoint;

        $path = parse_url($url, PHP_URL_PATH);

        $requestTime = (string) now()->timestamp;
        $nonce = (string) Str::uuid();

        $body = json_encode(
            $payload,
            JSON_THROW_ON_ERROR
        );

        $bodyHash = hash('sha256', $body);

        $canonicalQuery = '';

        $stringToSign = implode("\n", [
            $method,
            $path,
            $canonicalQuery,
            $clientId,
            $keyId,
            $requestTime,
            $nonce,
            $bodyHash
        ]);

        $signature = hash_hmac(
            'sha256',
            $stringToSign,
            $secret
        );

        $headers = [
            'X-Client-Id' => $clientId,
            'X-Key-Id' => $keyId,
            'X-Request-Time' => $requestTime,
            'X-Nonce' => $nonce,
            'X-Signature' => $signature,
            'Idempotency-Key' => $idempotencyKey,
            'Accept' => 'application/json',
        ];

        return Http::withHeaders($headers)
            ->connectTimeout(
                config('integrations.http.connect_timeout', 5)
            )
            ->timeout(
                config('integrations.http.timeout', 15)
            )
            ->withoutRedirecting()
            ->withBody($body, 'application/json')
            ->send($method, $url);
    }
}
