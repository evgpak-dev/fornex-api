<?php

declare(strict_types=1);

namespace LocalScoped\Fornex;

interface HttpClientInterface
{
    public function request(string $method, string $url, array $headers, ?array $payload = null): array;
}
