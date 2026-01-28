<?php
// VectorSearchService - Dual Query Hybrid Search

public function dualQueryHybridSearch(
    string $query,
    int $limit = 15,
    float $distanceThreshold = 0.65,
    int $minResults = 5
): array {
    // 1. Search with ORIGINAL query
    $preprocessed = $this->preprocessQueryForEmbedding($query);
    $expanded = $this->expandQuery($preprocessed);
    $embeddingOriginal = $this->embeddingService
        ->generateEmbedding($expanded);

    // 2. Search with LLM-NORMALIZED query
    $normalized = $this->queryNormalizer->normalizeQuery($query);
    $embeddingNormalized = $this->embeddingService
        ->generateEmbedding($this->expandQuery($normalized));

    // 3. Get results from BOTH pipelines
    $resultsOriginal = $this->repository->findSimilarChunksHybrid(
        $embeddingOriginal['embedding'], $preprocessed, $limit * 2
    );
    $resultsNormalized = $this->repository->findSimilarChunksHybrid(
        $embeddingNormalized['embedding'], $normalized, $limit * 2
    );

    // 4. Merge with Reciprocal Rank Fusion (RRF)
    $merged = $this->mergeWithRRF($resultsOriginal, $resultsNormalized);

    // 5. Apply threshold and limit
    return $this->applyThresholdAndLimit(
        $merged, $distanceThreshold, $minResults, $limit
    );
}
