# Presentation Structure (FINAL)

> **Key Insight:** The magic is the ARCHITECTURE as a whole - how all pieces fit together

## Badges
- `🤖 AI Stuff` - AI/ML concepts (framework agnostic)
- `🔧 Framework Agnostic` - Works with any language/framework
- `🟣 Symfony` - Symfony-specific implementation

---

## Flow (~40 minutes)

---

### PART 1: INTRO (5 min)

**Slide 1: Title**
- "Homemade AI Chatbot: Symfony, RAG & OCR"
- Jan Mikeš
- Tech meetup #39, 28.1.2026, Ostrava Impact Hub

**Slide 2: The Requirements**
- Budget: max $50/month for OpenAI → actually using ~$3! 💰
- Must be self-hosted (cost savings)
- Can't fine-tune LLM → too expensive to run on our hardware
- Solution: RAG + vector search = efficient!
- *[IMAGE: A humorous digital illustration for a tech presentation slide. A developer looking relieved and happy, holding a tiny piggy bank with "$3" written on it, while a giant menacing "$50" price tag looms in the background but is crossed out. Clean, modern flat illustration style with tech/startup vibes. Light background, vibrant colors. No text in image.]*

**Slide 3: What We Built** 🎬 LIVE DEMO
- Quick demo of the chatbot
- "A chatbot that understands our municipal website"
- Runs on Hetzner server, LA barely hits 1-2
- ~100 conversations/day
- *[LIVE: Show chatbot, ask a simple question]*

**Slide 4: Why Build Your Own?**
- Control over your data
- Cost efficiency (SaaS = per-message pricing 💸)
- Customization for Czech language
- Because we can! (and it's fun)

---

### PART 2: QUICK GLOSSARY (6 min)

**Slide 5: What is RAG?** `🤖 AI Stuff`
- **R**etrieval **A**ugmented **G**eneration
- "Give the AI your documents as a cheat sheet"
- LLM doesn't know your data → we give it context
- *[IMAGE: A funny digital illustration for a tech presentation. A friendly robot student sitting at a school desk during an exam, casually peeking at a colorful cheat sheet labeled with database icons and document symbols. The robot looks clever and mischievous. Clean flat illustration style, light background, playful tech aesthetic. No text in image.]*

**Slide 6: What is a Vector & Embedding?** `🤖 AI Stuff`
- **Vector** = Text converted to numbers (array of floats)
- **Embedding** = The process: Text → Vector
- Similar meaning = similar numbers ("King" ↔ "Queen" close, "Banana" far)
- OpenAI does this (text-embedding-3-small) → **1536 numbers per chunk**
- *[IMAGE: A whimsical digital illustration showing words floating in 3D space like stars. Words "King" and "Queen" are close together connected by a dotted line, while "Banana" floats far away looking lonely. The space has a subtle grid pattern suggesting mathematical coordinates. Clean modern illustration, tech presentation style, light background.]*

**Slide 7: What is Chunking & Why?** `🤖 AI Stuff`
- Documents are too big → split into chunks (~1000 tokens)
- **Why?** Better semantic matching (whole doc = too vague)
- **Why?** Token limits on embedding API
- **Why?** More precise retrieval (find the RIGHT paragraph, not whole PDF)
- *[DIAGRAM: Document split into puzzle pieces]*

**Slide 8: What is Ingestion?** `🔧 Framework Agnostic`
- "Feeding" content into the system
- Extract text → Clean → Chunk → Embed → Store
- Runs once (or on content change), not per query
- Our case: **cron job / console command** (not async queue)

**Slide 9: What is OCR?** `🤖 AI Stuff`
- **O**ptical **C**haracter **R**ecognition
- "Teaching computers to read"
- Scanned PDFs, photos of documents, images with text
- *[IMAGE: A charming digital illustration of a cute robot with magnifying-glass eyes, squinting hard at a crumpled piece of paper, trying to read messy handwriting. The robot has a confused but determined expression. Small question marks float around its head. Clean flat illustration style, playful tech aesthetic, light background. No text in image.]*

**Slide 10: What is Moderation API?** `🤖 AI Stuff`
- OpenAI's content safety filter
- Checks user input BEFORE processing
- Blocks: hate speech, violence, self-harm, etc.
- **Why?** Protect your system from abuse
- Cheap insurance (~free tier covers most use cases)

---

### PART 3: THE ARCHITECTURE ⭐ (10 min) - MAIN EVENT

**Slide 11: The Big Picture** `🔧 Framework Agnostic`
- Full architecture diagram showing ALL components
- *[DIAGRAM: Complete system overview]*

```
┌─────────────────────────────────────────────────────────┐
│                    FRONTEND                              │
│  Symfony 7 + Stimulus + Bootstrap 5                     │
│  Chat Widget                                             │
├─────────────────────────────────────────────────────────┤
│                    SYMFONY APP                           │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐     │
│  │ Ingestion   │  │ RAG Query   │  │ Chat        │     │
│  │ (cron)      │  │ Pipeline    │  │ Controller  │     │
│  └─────────────┘  └─────────────┘  └─────────────┘     │
├─────────────────────────────────────────────────────────┤
│                    DATA LAYER                            │
│  PostgreSQL 17 + pgvector    │    Redis 7 (cache)      │
├─────────────────────────────────────────────────────────┤
│                    EXTERNAL SERVICES                     │
│  OpenAI APIs: GPT-4o-mini │ Embeddings │ Vision │ Mod  │
│  Strapi CMS (content source)                            │
└─────────────────────────────────────────────────────────┘
```

**Slide 12: Two Pipelines** `🔧 Framework Agnostic`
- **Ingestion** (offline, cron) - Get content INTO the system
- **Query** (realtime, per request) - Answer user questions
- *[DIAGRAM: Simple two arrows/flows]*

**Slide 13: Ingestion Pipeline** `🔧 Framework Agnostic`
```
Content Sources          Processing              Storage
─────────────────────────────────────────────────────────
Strapi CMS      ─┐
(web content)    │      ┌──────────┐      ┌──────────┐
                 ├──────│ Extract  │──────│ Chunk    │
PDF files       ─┤      │ Text     │      │ (1000    │
                 │      └──────────┘      │ tokens)  │
Images (OCR)    ─┘           │            └────┬─────┘
                             │                 │
                             ▼                 ▼
                      ┌──────────┐      ┌──────────┐
                      │ Clean &  │      │ Generate │
                      │ Normalize│      │ Embedding│
                      └──────────┘      └────┬─────┘
                                             │
                                             ▼
                                      ┌──────────┐
                                      │ pgvector │
                                      │ Storage  │
                                      └──────────┘
```

**Slide 14: Query Pipeline** `🔧 Framework Agnostic`
```
User Question
     │
     ▼
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│ Moderation  │────▶│ Embed Query │────▶│ Vector      │
│ Check       │     │             │     │ Search      │
└─────────────┘     └─────────────┘     └──────┬──────┘
                                               │
     ┌─────────────────────────────────────────┘
     │
     ▼
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│ Build       │────▶│ LLM Call    │────▶│ Stream      │
│ Context     │     │ + Context   │     │ Response    │
└─────────────┘     └─────────────┘     └─────────────┘
```

**Slide 15: Tech Stack**
| Component | Technology | Badge |
|-----------|------------|-------|
| Framework | Symfony 7 | `🟣 Symfony` |
| Database | PostgreSQL 17 + pgvector | `🔧 Framework Agnostic` |
| Cache | Redis 7 | `🔧 Framework Agnostic` |
| CMS | Strapi 5 | `🔧 Framework Agnostic` |
| AI | OpenAI APIs (GPT-4o-mini, Embeddings, Vision, Moderation) | `🤖 AI Stuff` |

**Slide 16: Database Schema - Why This Structure?** `🔧 Framework Agnostic`
- **AiDocument** → source reference (URL, hash for change detection)
- **AiChunk** → text pieces (why separate? reindex without re-fetching!)
- **AiEmbedding** → vector (why separate? swap embedding model easily!)
- **AiConversation + AiMessage** → chat history for context window
- *[DIAGRAM: Entity relationship with annotations]*

---

### PART 4: THE MAGIC - HOW IT WORKS (10 min)

**Slide 17: Hybrid Search - Why & How** `🤖 AI Stuff`
- Pure vector search can miss exact keywords
- Pure keyword search misses semantic meaning
- **Solution:** Combine both!
- Dual query: original + LLM-normalized ("starosta" → "mayor, leadership")
- **Reciprocal Rank Fusion (RRF)** - merge rankings fairly
- Czech tweaks: stemming, stop words removal
- *[CODE snippet: VectorSearchService]*

**Slide 18: OCR Pipeline** `🤖 AI Stuff` ⭐ Deep Dive
- The challenge: PDFs can be text OR scanned images
- Decision tree:
  1. Try PDF text extraction (Smalot\PdfParser)
  2. If garbage/empty → fallback to Vision API
  3. Pure images → Vision API directly
- *[DIAGRAM: OCR decision flowchart]*

**Slide 19: OCR Code** `🟣 Symfony`
- *[CODE: ImageOcrService - the key parts]*
- Exponential backoff for rate limits (429 errors)
- Error handling & retry logic

**Slide 20: Context Building** `🔧 Framework Agnostic`
- How we feed the LLM
- Token limits (2000 tokens context max)
- Format: "[Source 1: Title]\n content..."
- Citations for transparency
- *[CODE snippet: ContextBuilder]*

**Slide 21: Real-Time Streaming - How?** `🟣 Symfony`
- User sends message → Server streams response
- **Direct SSE** (Server-Sent Events) - NO Mercure needed!
- Symfony `StreamedResponse` + `flush()`
- OpenAI stream: true → yields token by token
- Frontend: `ReadableStream` + EventSource parsing
- *[CODE snippet: SendMessageController streaming]*

---

### PART 5: SYMFONY SPECIFICS (2 min)

**Slide 22: Symfony Goodies** `🟣 Symfony`
- **Doctrine** - pgvector custom type, entities
- **Console Commands** - ingestion via cron
- **Stimulus** - Chat widget JS controller
- **StreamedResponse** - SSE streaming
- **HttpClient** - OpenAI API calls with streaming
- *[CODE snippets if time]*

---

### PART 6: LESSONS & FUTURE (4 min)

**Slide 23: Lessons Learned**
- Start simple, iterate
- Chunking strategy matters A LOT
- Cache everything (query normalization = 24h cache)
- Czech language needs special love (stemming, diacritics)
- Test with real user questions early!

**Slide 24: The Feedback Loop** `🔧 Framework Agnostic`
- Users can rate responses (👍/👎)
- Collect: what worked, what didn't
- Which questions have no good answer?
- Identify content gaps → add to CMS
- *[DIAGRAM: Feedback cycle]*

**Slide 25: Learning from Feedback**
- Analyze failed queries → improve chunking
- Find missing content → add to CMS
- Tune search parameters (distance thresholds)
- Prompt engineering iterations
- "The chatbot gets smarter over time"

**Slide 26: Going Agentic?** `🤖 AI Stuff` 🤖
- Current: Q&A chatbot (reactive)
- Future: Agentic AI (proactive)
  - "Book me a room at the town hall"
  - "Submit this form for me"
  - Tool use / function calling
- MCP (Model Context Protocol) - hot topic!
- *[IMAGE: A futuristic digital illustration of a confident robot assistant with multiple arms, each holding different tools: a calendar, a form/document, a phone, a booking confirmation. The robot looks helpful and capable, like a super-powered assistant. Clean modern illustration style, tech presentation aesthetic, light background. No text in image.]*

---

### PART 7: WRAP UP (2 min)

**Slide 27: It's Open Source!** 🎉
- GitHub: github.com/janmikes/terlicko.cz
- Full docs in /docs directory
- PRs welcome!

**Slide 28: Q&A**
- Questions?
- *[Contact info, social links]*

---

## Summary

| Part | Slides | Time | Focus |
|------|--------|------|-------|
| Intro + Demo | 1-4 | 5 min | Requirements, LIVE DEMO, why DIY |
| Glossary | 5-10 | 6 min | RAG, Vector, Chunk, Ingestion, OCR, Moderation |
| Architecture | 11-16 | 10 min | ⭐ THE MAIN EVENT |
| How It Works | 17-21 | 10 min | Hybrid search, OCR, Context, Streaming |
| Symfony | 22 | 2 min | Framework specifics |
| Lessons & Future | 23-26 | 4 min | Feedback loop, agentic |
| Wrap Up | 27-28 | 2 min | Open source, Q&A |

**Total: ~28 slides, ~39 minutes** ✅

---

## Visual Assets Needed

### Diagrams (to be created programmatically)
- [ ] Full architecture overview (Slide 11)
- [ ] Two pipelines simple view (Slide 12)
- [ ] Ingestion pipeline flow (Slide 13)
- [ ] Query pipeline flow (Slide 14)
- [ ] Database ER diagram (Slide 16)
- [ ] OCR decision flowchart (Slide 18)
- [ ] Feedback cycle (Slide 24)
- [ ] Chunking visualization (Slide 7)

### Code Snippets (to be extracted from repo)
- [ ] VectorSearchService - hybrid search (Slide 17)
- [ ] ImageOcrService - key method (Slide 19)
- [ ] ContextBuilder - context assembly (Slide 20)
- [ ] SendMessageController - streaming (Slide 21)
- [ ] Doctrine entity example (Slide 22)

### Images (AI-generated, prompts inline above)
- [ ] Budget meme (Slide 2)
- [ ] RAG cheat sheet robot (Slide 5)
- [ ] Vector 3D space (Slide 6)
- [ ] OCR robot reading (Slide 9)
- [ ] Agentic robot with tools (Slide 26)

---

## Notes
- Architecture is the STAR - spend time on diagrams
- Code should be BIG and readable (18-20pt minimum)
- Keep bullet points minimal (max 3-4 per slide)
- Diagrams > text always
- Badges help audience know what's transferable vs Symfony-specific
- One demo at the start is enough - shows the "wow" before explaining how
