---
theme: default
title: Homemade AI Chatbot - Symfony, RAG & OCR
info: |
  ## Homemade AI Chatbot
  Symfony, RAG & OCR

  Tech meetup #39 | 28.1.2026 | Ostrava Impact Hub
author: Jan Mikeš
keywords: symfony,rag,ai,chatbot,ocr,pgvector
highlighter: shiki
drawings:
  persist: false
transition: fade
mdc: true
themeConfig:
  primary: '#2563eb'
mermaid:
  theme: base
  themeVariables:
    primaryColor: '#1e293b'
    primaryTextColor: '#ffffff'
    primaryBorderColor: '#1e293b'
    lineColor: '#0f172a'
    secondaryColor: '#3b82f6'
    secondaryTextColor: '#ffffff'
    fontFamily: 'JetBrains Mono, monospace'
    fontSize: '16px'
    nodeBorder: '#1e293b'
    mainBkg: '#1e293b'
    clusterBkg: 'transparent'
    clusterBorder: '#94a3b8'
    edgeLabelBackground: '#ffffff'
    nodeTextColor: '#ffffff'
    arrowheadColor: '#0f172a'
  flowchart:
    nodeSpacing: 80
    rankSpacing: 100
---

# Homemade AI Chatbot
## Symfony, RAG & OCR

<div class="pt-8">
  <span class="px-4 py-2 rounded bg-slate-800 text-white font-semibold">Tech meetup #39</span>
  <span class="ml-4 text-slate-500">28.1.2026 · Ostrava Impact Hub</span>
</div>

<div class="mt-6 text-slate-400">
  Jan Mikeš
</div>

---

<img src="/terka.png" class="absolute inset-0 w-full h-full object-cover object-center" />

---
layout: center
---

# Live Demo

<div class="text-2xl mt-8 text-slate-400">
terlicko.cz
</div>

---

# The Requirements

<div class="grid grid-cols-2 gap-8 mt-4">

<div>

- **Budget:** max $50/month
- **Self-hosted**
- Can't fine-tune LLM
- **Solution:** RAG!

</div>

<div class="flex items-center justify-center">
  <img src="/requirements.png" class="h-72 rounded-lg" />
</div>

</div>

---

# Why Build Your Own?

- **Control your data** – stays on your server
- **Cost efficiency** – SaaS = per-message pricing
- **Fully customizable** – your rules, your prompts
- **Learn the process** – understand how AI really works
- **Czech language** – custom stemming, stop words
- **Because we can!**

---
layout: center
---

# Quick Glossary

---

# What is RAG?

**R**etrieval **A**ugmented **G**eneration

<div class="grid grid-cols-2 gap-8 mt-4">

<div>

- LLM doesn't know **your** data
- We **retrieve** relevant context first
- Then **generate** response with it
- Like plugging in a **USB drive** with your docs

</div>

<div class="flex items-center justify-center">
  <img src="/rag-robot.png" class="h-56 rounded-lg" />
</div>

</div>

---

# Fine-tuning vs RAG

<div class="grid grid-cols-2 gap-3 mt-1">

<div class="px-4 py-3 bg-amber-50 rounded-lg border border-amber-200 leading-snug">
  <div class="font-bold mb-2">Fine-tuning</div>
  <div>• Train model on your data</div>
  <div>• Expensive ($$$)</div>
  <div>• Static – needs retraining</div>
  <div>• Good for: style, tone, format</div>
</div>

<div class="px-4 py-3 bg-blue-50 rounded-lg border border-blue-200 leading-snug">
  <div class="font-bold mb-2">RAG</div>
  <div>• Keep model as-is</div>
  <div>• Cheap (just API calls)</div>
  <div>• Dynamic – update anytime</div>
  <div>• Data stays on your server</div>
  <div>• Good for: facts, docs, knowledge</div>
</div>

</div>

<div class="mt-2 px-2 py-1 bg-emerald-50 rounded-lg border border-emerald-200 text-center text-sm">

**Our case:** Dynamic content (CMS) + limited budget = **RAG wins**

</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">Without RAG</div>

<div class="flex items-center justify-center gap-6 text-xl h-full">
  <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Question</div>
  <div class="text-slate-400">→</div>
  <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">LLM</div>
  <div class="text-slate-400">→</div>
  <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Answer</div>
</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">With RAG</div>

<div class="flex items-center justify-center gap-4 text-xl h-full">
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Question</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-blue-600 text-white rounded-lg">Context</div>
    <div class="text-sm text-slate-400 mt-1">from your data</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">LLM</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Answer</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">With RAG</div>

<div class="flex items-center justify-center gap-4 text-xl h-full">
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Question</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-blue-600 text-white rounded-lg">Retrieve</div>
    <div class="text-sm text-slate-400 mt-1">vector search</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Context</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">LLM</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
  <div class="text-slate-400">→</div>
  <div class="flex flex-col items-center">
    <div class="px-6 py-4 bg-slate-800 text-white rounded-lg">Answer</div>
    <div class="text-sm text-transparent mt-1">_</div>
  </div>
</div>

---

# What is a Vector?

<div class="absolute top-28 left-12 w-[480px]">

- **Vector** = Text → array of numbers
- **Embedding** = API call to convert text
- Similar meaning = **similar numbers**
- Model: **text-embedding-3-small**
- Output: **1536 dimensions**

</div>

<div class="absolute top-28 right-12">
  <img src="/vector-space.png" class="h-44 rounded-lg" />
</div>

<div class="absolute bottom-8 left-12 right-12">

```php
$response = $openai->embeddings()->create([
    'model' => 'text-embedding-3-small',
    'input' => 'Who is the mayor?'
]);
// Returns: [0.023, -0.041, 0.089, ...]
```

</div>

---

# Vectors Are Just an Index

<div class="grid grid-cols-2 gap-8 mt-4">

<div>

**The flow:**

1. Question → convert to **vector**
2. Vector search → find similar chunks
3. Get the **TEXT** of those chunks
4. Send **TEXT** to OpenAI

</div>

<div>

**Key insight:**

LLM never sees vectors!

Vectors = **library index cards**
<span class="text-slate-400">(fast lookup)</span>

LLM call = **reading the actual pages**
<span class="text-slate-400">(understands text only)</span>

</div>

</div>

---

<img src="/vectors.png" class="absolute inset-0 w-full h-full object-cover object-left-top" />

<div class="absolute bottom-8 right-8 text-4xl font-bold text-white drop-shadow-lg bg-slate-900/70 px-6 py-3 rounded-lg">
  VECTORS... vectors everywhere 🚀
</div>

---

# Querying Vectors

```php
public function findSimilarChunks(array $embedding, int $limit = 10): array
{
    $vector = '[' . implode(',', $embedding) . ']';

    return $this->connection->fetchAllAssociative(
        'SELECT c.content, c.source_url, (e.vector <=> :vector) AS distance
         FROM ai_embeddings e
         JOIN ai_chunks c ON c.id = e.chunk_id
         WHERE (e.vector <=> :vector) < 0.7
         ORDER BY distance
         LIMIT :limit',
        ['vector' => $vector, 'limit' => $limit]
    );
}
```

<div class="text-slate-500 text-sm mt-2">

`<=>` = cosine distance (pgvector) · Lower = more similar · **0.7 threshold** filters weak matches

</div>

---

# What is Chunking?

Documents are too big → split into smaller pieces

<div class="grid grid-cols-3 gap-6 mt-6">

<div class="p-6 bg-red-50 rounded-lg text-center border border-red-200">
  <div class="text-4xl mb-2">📄</div>
  <div class="font-bold">Whole Doc</div>
  <div class="text-sm text-slate-400">10,000 tokens</div>
  <div class="text-red-500 mt-2 text-sm">Too vague</div>
</div>

<div class="text-4xl flex items-center justify-center text-slate-300">→</div>

<div class="p-6 bg-emerald-50 rounded-lg text-center border border-emerald-200">
  <div class="text-4xl mb-2">📦📦📦</div>
  <div class="font-bold">Chunks</div>
  <div class="text-sm text-slate-400">~1000 tokens</div>
  <div class="text-emerald-500 mt-2 text-sm">Precise</div>
</div>

</div>

---

# What is Ingestion?

"Feeding" your content into the system

- Runs **once** (or on content change)
- NOT per user query
- Our case: **cron job**

---

# What is OCR?

**O**ptical **C**haracter **R**ecognition

<div class="grid grid-cols-2 gap-8 mt-4">

<div>

- Teaching computers to **read**
- Scanned PDFs
- Photos of documents
- Images with text

</div>

<div class="flex items-center justify-center">
  <img src="/ocr-robot.png" class="h-48 rounded-lg" />
</div>

</div>

---

# What is Moderation API?

OpenAI's content safety filter

<div class="grid grid-cols-2 gap-8 mt-4">

<div>

- Checks input **before** processing
- Can also filter **bot responses**
- Blocks hate, violence, self-harm
- **Cheap insurance** (~free tier)

</div>

<div>

```php
if ($this->moderation->shouldBlock($msg)) {
    return new JsonResponse([
        'error' => 'Blocked'
    ], 400);
}
```

</div>

</div>

---
layout: center
---

# The Architecture

---

# The Big Picture

<div class="grid grid-cols-2 gap-8">

<div>

**Frontend**
- Chat widget (Stimulus + Bootstrap)
- Symfony UX Live Components

**Backend**
- Symfony 7

</div>

<div>

**Data**
- PostgreSQL + pgvector
- Redis cache

**External**
- OpenAI APIs
- Strapi CMS

</div>

</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">Architecture Overview</div>

<div class="flex flex-col items-center gap-4 mt-12">

<div class="flex items-center gap-4">
  <div class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm">Chat Widget</div>
  <div class="text-slate-400 text-sm">↔ SSE</div>
  <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Controller</div>
  <div class="text-slate-400">→</div>
  <div class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">RAG Pipeline</div>
</div>

<div class="text-slate-300 text-xl">↓</div>

<div class="flex items-center gap-6">
  <div class="px-4 py-2 bg-slate-700 text-white rounded-lg text-sm border border-slate-500">PostgreSQL</div>
  <div class="px-4 py-2 bg-slate-700 text-white rounded-lg text-sm border border-slate-500">Redis</div>
  <div class="px-4 py-2 bg-slate-700 text-white rounded-lg text-sm border border-slate-500">OpenAI</div>
</div>

<div class="text-slate-300 text-xl mt-4">↑</div>

<div class="flex items-center gap-4">
  <div class="px-4 py-2 bg-amber-600 text-white rounded-lg text-sm">Ingestion</div>
  <div class="text-slate-400">←</div>
  <div class="px-4 py-2 bg-slate-700 text-white rounded-lg text-sm border border-slate-500">Strapi CMS</div>
</div>

</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">Two Pipelines</div>

<div class="flex flex-col gap-8 mt-16">

<div class="flex items-center gap-4">
  <div class="w-24 text-right text-slate-400 text-sm">Ingestion</div>
  <div class="flex items-center gap-3">
    <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Content</div>
    <div class="text-slate-400">→</div>
    <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Embed</div>
    <div class="text-slate-400">→</div>
    <div class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">Store</div>
  </div>
</div>

<div class="flex justify-center">
  <div class="text-slate-300 text-2xl ml-32">↓</div>
</div>

<div class="flex items-center gap-4">
  <div class="w-24 text-right text-slate-400 text-sm">Query</div>
  <div class="flex items-center gap-3">
    <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Question</div>
    <div class="text-slate-400">→</div>
    <div class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">Search</div>
    <div class="text-slate-400">→</div>
    <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">LLM</div>
    <div class="text-slate-400">→</div>
    <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Response</div>
  </div>
</div>

</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">Ingestion Pipeline</div>
<div class="absolute top-16 left-0 right-0 text-center text-slate-400 text-sm">Offline · Runs via cron</div>

<div class="flex items-center justify-center gap-4 h-full">

<div class="flex flex-col gap-2">
  <div class="px-3 py-2 bg-amber-600 text-white rounded-lg text-sm">Strapi</div>
  <div class="px-3 py-2 bg-amber-600 text-white rounded-lg text-sm">PDFs</div>
  <div class="px-3 py-2 bg-amber-600 text-white rounded-lg text-sm">Images</div>
</div>

<div class="text-slate-400">→</div>

<div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm">Extract</div>
<div class="text-slate-400">→</div>
<div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm">Clean</div>
<div class="text-slate-400">→</div>
<div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm">Chunk</div>
<div class="text-slate-400">→</div>
<div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm">Embed</div>
<div class="text-slate-400">→</div>
<div class="px-4 py-3 bg-blue-600 text-white rounded-lg text-sm">pgvector</div>

</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">Query Pipeline</div>
<div class="absolute top-16 left-0 right-0 text-center text-slate-400 text-sm">Realtime · ~1-3 seconds</div>

<div class="flex flex-col items-center justify-center gap-4 h-full">

<div class="flex items-center gap-3">
  <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Question</div>
  <div class="text-slate-400">→</div>
  <div class="px-4 py-2 bg-amber-600 text-white rounded-lg text-sm rotate-45 transform scale-90">Moderate</div>
  <div class="flex flex-col items-start gap-1 ml-2">
    <div class="flex items-center gap-3">
      <div class="text-emerald-500 text-xs">safe →</div>
      <div class="px-3 py-2 bg-slate-800 text-white rounded-lg text-sm">Embed</div>
      <div class="text-slate-400">→</div>
      <div class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm">Search</div>
      <div class="text-slate-400">→</div>
      <div class="px-3 py-2 bg-slate-800 text-white rounded-lg text-sm">Context</div>
      <div class="text-slate-400">→</div>
      <div class="px-3 py-2 bg-slate-800 text-white rounded-lg text-sm">LLM</div>
      <div class="text-slate-400">→</div>
      <div class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-sm">Stream</div>
    </div>
  </div>
</div>

<div class="flex items-center ml-36">
  <div class="text-red-500 text-xs mr-2">blocked ↓</div>
  <div class="px-3 py-2 bg-red-600 text-white rounded-lg text-sm">Reject</div>
</div>

</div>

---

# Database Schema

**5 normalized tables:**

- `ai_documents` – source URLs + hash
- `ai_chunks` – content pieces
- `ai_embeddings` – vectors (1536d)
- `ai_conversations` – guest sessions
- `ai_messages` – chat history

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">Database Schema</div>

<div class="flex flex-col items-center justify-center gap-8 h-full">

<div class="flex items-center gap-4">
  <div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm font-mono">ai_documents</div>
  <div class="text-slate-400 text-sm">1 ──&lt; n</div>
  <div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm font-mono">ai_chunks</div>
  <div class="text-slate-400 text-sm">1 ── 1</div>
  <div class="px-4 py-3 bg-blue-600 text-white rounded-lg text-sm font-mono">ai_embeddings</div>
</div>

<div class="flex items-center gap-4">
  <div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm font-mono">ai_conversations</div>
  <div class="text-slate-400 text-sm">1 ──&lt; n</div>
  <div class="px-4 py-3 bg-slate-800 text-white rounded-lg text-sm font-mono">ai_messages</div>
</div>

</div>

---
layout: center
---

# How It Works

---

# Hybrid Search

Why not just vectors?

<div class="grid grid-cols-2 gap-6 mt-4">

<div class="p-4 bg-red-50 rounded-lg border border-red-200">

**Pure Vector**

Can miss exact keywords
"IČO 12345678" might fail

</div>

<div class="p-4 bg-red-50 rounded-lg border border-red-200">

**Pure Keyword**

Misses semantic meaning
"mayor" won't find "starosta"

</div>

</div>

<div class="p-4 bg-emerald-50 rounded-lg border border-emerald-200 mt-4">

**Hybrid = Best of both!** Two searches + RRF merge

</div>

---

# Hybrid Search Code

```php
public function dualQueryHybridSearch(string $query): array
{
    // 1. Search with ORIGINAL query
    $resultsOriginal = $this->repo->findSimilar($this->embed($query));

    // 2. Search with LLM-NORMALIZED query
    $normalized = $this->normalizer->normalize($query);
    $resultsNorm = $this->repo->findSimilar($this->embed($normalized));

    // 3. Merge with RRF (score = 1/(k + rank), k=60)
    return $this->mergeWithRRF($resultsOriginal, $resultsNorm);
}
```

<div class="mt-2 text-slate-500 text-sm">

**RRF** = Reciprocal Rank Fusion · Merges by rank position, not raw scores

</div>

---

<div class="absolute top-8 left-0 right-0 text-center text-2xl font-semibold">OCR Pipeline</div>

<div class="absolute top-20 left-0 right-0 text-center text-slate-400 text-sm">PDFs can be text OR scanned images</div>

<div class="grid grid-cols-2 gap-8 mt-24 px-12">

<div class="p-4 bg-slate-50 rounded-lg border border-slate-200">
  <div class="font-semibold mb-3">📄 PDF with text</div>
  <div class="flex items-center gap-2 text-sm">
    <div class="px-3 py-1 bg-slate-800 text-white rounded">PDF</div>
    <div class="text-slate-400">→</div>
    <div class="px-3 py-1 bg-slate-800 text-white rounded">PdfParser</div>
    <div class="text-slate-400">→</div>
    <div class="px-3 py-1 bg-emerald-600 text-white rounded">Text</div>
  </div>
</div>

<div class="p-4 bg-slate-50 rounded-lg border border-slate-200">
  <div class="font-semibold mb-3">🖼️ Scanned / Image</div>
  <div class="flex items-center gap-2 text-sm">
    <div class="px-3 py-1 bg-slate-800 text-white rounded">Image</div>
    <div class="text-slate-400">→</div>
    <div class="px-3 py-1 bg-blue-600 text-white rounded">GPT-4 Vision</div>
    <div class="text-slate-400">→</div>
    <div class="px-3 py-1 bg-emerald-600 text-white rounded">Text</div>
  </div>
</div>

</div>

<div class="absolute bottom-12 left-0 right-0 text-center text-slate-400 text-sm">
  Fallback: If PdfParser finds no text → send to Vision API
</div>

---

# OCR Code

```php
$response = $this->client->request('POST', 'chat/completions', [
    'json' => [
        'model' => 'gpt-4o',
        'messages' => [[
            'role' => 'user',
            'content' => [
                ['type' => 'text', 'text' => 'Extract all text from image'],
                ['type' => 'image_url', 'image_url' => ['url' => $imageUrl]],
            ]
        ]]
    ]
]);

return $response->toArray()['choices'][0]['message']['content'];
```

---

# Context Building

```php
public function buildContext(array $results, int $max = 2000): array
{
    $parts = [];
    foreach ($results as $i => $r) {
        $text = "[Source {$i}]\n{$r['content']}";
        if ($this->tokens($text) + $current > $max) { break; }
        $parts[] = $text;
    }

    return ['context' => implode("\n---\n", $parts), 'sources' => $sources];
}
```

Token limit prevents exceeding LLM context window

---

# System Prompt

```php
$systemPrompt = <<<PROMPT
You are a helpful assistant for the town of Terlicko.
Answer ONLY based on the provided context.
If the answer is not in the context, say "I don't know".

Context:
{$context}
PROMPT;
```

The "secret sauce" – defines LLM behavior, injects context, sets boundaries

---

# Real-Time Streaming

<div class="grid grid-cols-2 gap-6">

<div>

- **Direct SSE** – no Mercure
- `StreamedResponse` + `flush()`
- OpenAI `stream: true`

</div>

<div>

```php
$response = new StreamedResponse();
$response->headers->set(
    'Content-Type',
    'text/event-stream'
);

$response->setCallback(function() {
    foreach ($this->ai->stream() as $chunk) {
        echo "data: {$chunk}\n\n";
        flush();
    }
});
```

</div>

</div>

---

# Symfony Goodies

<div class="grid grid-cols-2 gap-6">

<div>

- **Doctrine** – pgvector type
- **Console** – `ai:ingest`, `ai:search-test`
- **Stimulus** – chat widget
- **StreamedResponse** – SSE
- **HttpClient** – streaming

</div>

<div>

```php
#[ORM\Column(
    type: 'vector',
    options: ['dimensions' => 1536]
)]
private string $vector;

#[AsCommand(name: 'ai:ingest')]
class IngestCommand extends Command
{
    // --pdf-only, --force
}
```

</div>

</div>

---
layout: center
---

# Lessons & Future

---

# Lessons Learned

- **It's mostly search** – RAG = smart retrieval + text generation
- **Start simple, iterate** – MVP first
- **Chunking matters** – experiment with size
- **Cache everything** – 24h cache for normalization
- **Czech needs love** – stemming, diacritics
- **Test early** – users ask weird things
- **Limit it!** – people will try to abuse it

---

# The Feedback Loop

<div class="flex items-center gap-4 mt-4 justify-center">
  <div class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm">User</div>
  <div class="text-slate-400">→</div>
  <div class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">Bot</div>
  <div class="text-slate-400">→</div>
  <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Rating</div>
  <div class="text-slate-400">→</div>
  <div class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Analyze</div>
  <div class="text-slate-400">→</div>
  <div class="px-4 py-2 bg-amber-600 text-white rounded-lg text-sm">Improve</div>
  <div class="text-slate-300 text-xl ml-2">↻</div>
</div>

<div class="grid grid-cols-2 gap-4 mt-6 text-sm">

- Analyze failed queries → improve chunking
- Find missing content → add to CMS

- Tune parameters → distance thresholds
- Prompt engineering → iterate

</div>

---

# Going Agentic?

<div class="grid grid-cols-2 gap-8">

<div>

**Current: Q&A**

User asks → Bot answers

**Future: Agentic**

- "Book me a room"
- "Submit this form"
- Tool use / function calling
- **MCP** protocol

</div>

<div class="flex items-center justify-center">
  <img src="/agentic-robot.png" class="h-56 rounded-lg" />
</div>

</div>

---
layout: center
---

# It's Open Source

github.com/janmikes/terlicko.cz

---
layout: center
---

# Thank you!

## Questions?

<div class="mt-8 text-slate-400">
github.com/janmikes
</div>
