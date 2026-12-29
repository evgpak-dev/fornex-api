<?php

declare(strict_types=1);

namespace LocalScoped\Fornex\Endpoints\Account;

use LocalScoped\Fornex\Contracts\EndpointInterface;

class GetInvoicesEndpoint implements EndpointInterface
{
    public function getMethod(): string
    {
        return 'GET';
    }

    public function getPath(): string
    {
        return '/account/invoices';
    }

    public function getPayload(): ?array
    {
        return null;
    }

    public function transform(array $rawResponse): mixed
    {
        return $rawResponse;
    }
}
