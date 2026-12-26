<?php

declare(strict_types=1);

namespace LocalScoped\Fornex\Contracts;

interface EndpointInterface
{
    public function getMethod(): string;
    public function getPath(): string;
    public function getPayload(): ?array;
    public function transform(array $rawResponse): mixed;
}
