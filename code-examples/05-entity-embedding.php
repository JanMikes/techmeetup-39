<?php
// AiEmbedding Entity - Vector Column with pgvector

#[ORM\Entity(repositoryClass: AiEmbeddingRepository::class)]
#[ORM\Table(name: 'ai_embeddings')]
class AiEmbedding
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: UuidV7Generator::class)]
    private UuidInterface $id;

    #[ORM\OneToOne(targetEntity: AiChunk::class, inversedBy: 'embedding')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private AiChunk $chunk;

    /**
     * Vector embedding stored as pgvector
     * Format: "[0.123, -0.456, 0.789, ...]" (1536 floats)
     */
    #[ORM\Column(type: 'vector', options: ['dimensions' => 1536])]
    private string $vector;

    #[ORM\Column(type: Types::STRING, length: 100)]
    private string $model;  // "text-embedding-3-small"

    #[ORM\Column(type: Types::INTEGER)]
    private int $dimensions;  // 1536
}
