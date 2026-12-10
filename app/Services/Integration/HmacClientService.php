<?php

namespace App\Services\Integration;

use App\Enums\Integration\IntegrationSystem;
use App\Exceptions\Integration\PermanentIntegrationException;
use GuzzleHttp\Psr7\Request;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class HmacClientService
{
    private string $clientId;
    private string $keyId;
    private string $secret;
    private string $url;

    public function __construct()
    {
        $this->clientId = config('hmac.outbound.lucas.client_id');
        $this->keyId = config('hmac.outbound.lucas.key');
        $this->secret = config('hmac.outbound.lucas.secret');
        $this->url = config('hmac.outbound.lucas.url');
    }


    public function send(
        IntegrationSystem $destinationSystem,
        string $method,
        string $endpoint,
        array $payload,
        string $idempotencyKey
    ): Response {

        $system = strtolower($destinationSystem->value);

        $configuration = config("hmac.outbound.{$system}");

        error_log(json_encode($configuration));

        if (
            !$configuration ||
            empty($configuration['url']) ||
            empty($configuration['client_id']) ||
            empty($configuration['secret'])
        ) {
            throw new PermanentIntegrationException(
                'Invalid outbound integration configuration.'
            );
        }

        $method = strtoupper($method);

        if (!in_array($method, ['POST', 'PATCH', 'PUT', 'DELETE'], true)) {
            throw new PermanentIntegrationException(
                'Unsupported outbound HTTP method.'
            );
        }

        $url = rtrim($configuration['url'], '/') . $endpoint;

        $path = parse_url($url, PHP_URL_PATH);

        // http: //127.0.0.1:8000/api/v1/integrations/lucas/ch-authorization
        // http: //127.0.0.1:8000/api/v1/integrations/auth/verify
        if (parse_url($url, PHP_URL_QUERY) !== null) {
            throw new PermanentIntegrationException(
                'Query parameters are not supported by this outbox client.'
            );
        }

        $clientId = $configuration['client_id'];
        $keyId = $configuration['key_id'] ?? '';
        $secret = $configuration['secret'];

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
            $bodyHash,
            // $idempotencyKey,
        ]);

        $signature = hash_hmac(
            'sha256',
            $stringToSign,
            $secret
        );

        $headers = [
            'X-Client-Id' => $clientId,
            'X-Request-Time' => $requestTime,
            'X-Nonce' => $nonce,
            'X-Signature' => $signature,
            'Idempotency-Key' => $idempotencyKey,
            'Accept' => 'application/json',
        ];

        if ($keyId !== '') {
            $headers['X-Key-Id'] = $keyId;
        }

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

    public function login(
        array $data
    ): Response {

        $url = $this->url . '/api/v1/integrations/auth/verify';

        $requestTime = (string) now()->timestamp;

        $nonce = (string) Str::uuid();

        $body = json_encode($data, JSON_THROW_ON_ERROR);

        $bodyHash = hash('sha256', $body);

        $path = parse_url($url, PHP_URL_PATH);

        $canonicalQuery = '';

        $stringToSign = implode("\n", [
            'POST',
            $path,
            $canonicalQuery,
            $this->clientId,
            $this->keyId ?? '',
            $requestTime,
            $nonce,
            $bodyHash,
        ]);

        $signature = hash_hmac('sha256', $stringToSign, $this->secret);

        $headers = [
            'X-Client-Id' => $this->clientId,
            'X-Request-Time' => $requestTime,
            'X-Nonce' => $nonce,
            'X-Signature' => $signature,
            'Accept' => 'application/json',
        ];

        if ($this->keyId !== null && $this->keyId !== '') {
            $headers['X-Key-Id'] = $this->keyId;
        }

        $response = Http::withHeaders($headers)
            ->withBody($body, 'application/json')
            ->post($url);

        return $response;
    }
}
