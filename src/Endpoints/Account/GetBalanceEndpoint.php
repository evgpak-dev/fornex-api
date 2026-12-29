<?php

declare(strict_types=1);

namespace LocalScoped\Fornex\Endpoints\Account;

use LocalScoped\Fornex\Contracts\EndpointInterface;

class GetBalanceEndpoint implements EndpointInterface
{
    public function getMethod(): string
    {
        return 'GET';
    }

    public function getPath(): string
    {
        return '/account/balance';
    }

    public function getPayload(): ?array
    {
        return null;
    }

    public function transform(array $rawResponse): mixed
    {
        return [
            'balance'  => (float) ($rawResponse['balance'] ?? 0.0),
            'currency' => (string) ($rawResponse['currency'] ?? 'EUR'),
        ];
    }
}
