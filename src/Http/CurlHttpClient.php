<?php

declare(strict_types=1);

namespace LocalScoped\Fornex\Http;

use LocalScoped\Fornex\Contracts\HttpClientInterface;
use RuntimeException;

class CurlHttpClient implements HttpClientInterface
{
    public function request(string $method, string $url, array $headers, ?array $payload = null): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => 15,
        ]);

        if ($payload !== null && in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'], true)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $rawResponse = curl_exec($ch);
        $httpCode    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error       = curl_error($ch);
        curl_close($ch);

        if ($rawResponse === false) {
            throw new RuntimeException("HTTP Request failed: {$error}");
        }

        $data = json_decode((string) $rawResponse, true);

        if ($httpCode >= 400) {
            $msg = $data['message'] ?? $data['detail'] ?? "HTTP error {$httpCode}";
            throw new RuntimeException("API error ({$httpCode}): {$msg}");
        }

        return $data ?? [];
    }
}
