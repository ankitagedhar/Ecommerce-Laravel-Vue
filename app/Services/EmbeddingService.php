<?php

namespace App\Services;

use GuzzleHttp\Client;

class EmbeddingService
{
    protected Client $client;
    protected string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $this->model = env('OPENAI_EMBED_MODEL', 'text-embedding-3-small');

        $this->client = new Client([
            'base_uri' => 'https://api.openai.com/',
            'timeout'  => 30.0,
        ]);
    }

    /**
     * Get embedding vector for a text.
     *
     * @param string $text
     * @return array<float> embedding vector
     */
    public function getEmbedding(string $text): array
    {
        $response = $this->client->post('v1/embeddings', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'input' => $text,
                'model' => $this->model,
            ],
        ]);

        $body = json_decode((string) $response->getBody(), true);

        if (!isset($body['data'][0]['embedding'])) {
            throw new \RuntimeException('Failed to get embedding: ' . json_encode($body));
        }

        return $body['data'][0]['embedding'];
    }
}