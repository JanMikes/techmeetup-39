<?php
// ImageOcrService - OCR with Exponential Backoff

private const MAX_RETRIES = 3;
private const INITIAL_DELAY_MS = 1000;

public function extractText(string $imageUrl): array
{
    for ($attempt = 0; $attempt < self::MAX_RETRIES; $attempt++) {
        try {
            $response = $this->openaiClient->request('POST', 'chat/completions', [
                'json' => [
                    'model' => 'gpt-4o',  // Vision model
                    'messages' => [[
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => 'Extract all text from this image'],
                            ['type' => 'image_url', 'image_url' => ['url' => $imageUrl]],
                        ],
                    ]],
                    'max_tokens' => 4096,
                ],
            ]);

            $data = $response->toArray();
            return [
                'text' => $data['choices'][0]['message']['content'],
                'model' => $data['model'],
                'tokens' => $data['usage']['total_tokens'],
            ];

        } catch (HttpExceptionInterface $e) {
            $statusCode = $e->getResponse()->getStatusCode();

            // Retry on rate limit (429) or server errors (5xx)
            if ($statusCode === 429 || $statusCode >= 500) {
                $delayMs = self::INITIAL_DELAY_MS * (2 ** $attempt);
                usleep($delayMs * 1000);  // 1s, 2s, 4s
                continue;
            }
            throw $e;
        }
    }
}
