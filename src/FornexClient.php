<?php

declare(strict_types=1);

namespace LocalScoped\Fornex;

use LocalScoped\Fornex\Config\FornexConfig;
use LocalScoped\Fornex\Contracts\EndpointInterface;
use LocalScoped\Fornex\Contracts\HttpClientInterface;
use SensitiveParameter;

final readonly class FornexClient
{
    public function __construct(
        private FornexConfig $config,
        private HttpClientInterface $httpClient
    ) {}

    public static function create(
        #[SensitiveParameter] string $apiKey,
        HttpClientInterface $httpClient,
    ): self {
        $config = new FornexConfig($apiKey);

        return new self(
            config: $config,
            httpClient: $httpClient
        );
    }

    public function execute(EndpointInterface $endpoint): mixed
    {
        $url = rtrim($this->config->baseUrl, '/') . '/' . ltrim($endpoint->getPath(), '/');

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Api-Key ' . $this->config->apiKey,
        ];

        $rawResponse = $this->httpClient->request(
            method: $endpoint->getMethod(),
            url: $url,
            headers: $headers,
            payload: $endpoint->getPayload()
        );

        return $endpoint->transform($rawResponse);
    }
}
