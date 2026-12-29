<?php

declare(strict_types=1);

namespace LocalScoped\Fornex\Config;

use InvalidArgumentException;
use SensitiveParameter;

final readonly class FornexConfig
{
    public string $apiKey;

    public function __construct(
        #[SensitiveParameter] string $apiKey,
        public string $baseUrl = 'https://fornex.com/api',
        public int $timeout = 15,
    ) {
        $trimmed = trim($apiKey);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Fornex API key cannot be empty.');
        }

        $this->apiKey = $trimmed;
    }

    public function __debugInfo(): array
    {
        return [
            'apiKey'  => '****' . substr($this->apiKey, -4),
            'baseUrl' => $this->baseUrl,
            'timeout' => $this->timeout,
        ];
    }
}
