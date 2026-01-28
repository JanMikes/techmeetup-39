<?php
// ContextBuilder - Build Context for LLM

public function buildContext(array $searchResults, int $maxTokens = 2000): array
{
    $contextParts = [];
    $sources = [];
    $currentTokens = 0;
    $sourceIndex = 1;

    foreach ($searchResults as $result) {
        $chunkText = $this->cleanChunkContent($result['content']);
        $title = $result['title'];

        // Format: "[Zdroj 1: Title]\n content..."
        $formattedChunk = "[Zdroj {$sourceIndex}: {$title}]\n{$chunkText}";
        $chunkTokens = $this->estimateTokens($formattedChunk);

        // Stop if exceeds max tokens
        if ($currentTokens + $chunkTokens > $maxTokens) {
            break;
        }

        $contextParts[] = $formattedChunk;
        $currentTokens += $chunkTokens;

        // Track unique sources for citations
        $sources[] = [
            'url' => $result['source_url'],
            'title' => $title,
            'type' => $result['document_type'],
        ];
        $sourceIndex++;
    }

    return [
        'context' => implode("\n\n---\n\n", $contextParts),
        'sources' => $sources,
    ];
}
