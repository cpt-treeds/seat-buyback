<?php

namespace EveBuyback\\Services;

use Illuminate\\Http\\Client\\Factory as HttpFactory;
use RuntimeException;

class JaniceClient
{
    public function __construct(
        private HttpFactory $http,
        private string $baseUrl,
        private ?string $apiKey,
        private int $timeout = 20
    ) {}

    /**
     * Janice v1 pricer accepts a plain-text list with one item name per line
     * and an API key in the query string.
     */
    public function appraise(string $itemsText): array
    {
        if (!$this->apiKey) {
            throw new RuntimeException('Janice API key is not configured.');
        }

        $url = rtrim($this->baseUrl, '/') . '/pricer?key=' . rawurlencode($this->apiKey);
        $response = $this->http
            ->timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'text/plain',
                'Accept' => 'application/json',
            ])
            ->withBody($itemsText, 'text/plain')
            ->post($url);

        if (!$response->successful()) {
            throw new RuntimeException('Janice appraisal failed (HTTP ' . $response->status() . ').');
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new RuntimeException('Janice returned an unexpected response.');
        }

        return $data;
    }
}
