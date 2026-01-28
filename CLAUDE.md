# AI Talk Terlicko - Presentation Project

## Overview
**Title:** Homemade AI Chatbot: Symfony, RAG & OCR
**Event:** Tech meetup #39
**Date:** 28.1.2026
**Location:** Ostrava Impact Hub
**Duration:** 40 minutes
**Language:** Czech (title in English for international appeal)

## Target Audience
- PHP/Symfony developers
- Tech meetup community
- Various experience levels

## Presentation Goals
- End-to-end view of building a custom AI chatbot from scratch
- Show RAG architecture and implementation
- Demonstrate OCR pipeline for PDFs and images
- All in Symfony!

## Style Guidelines
- **Short and bold** slide content
- Few points per slide
- Catchy and slightly interactive
- Funny images where appropriate
- Code examples included
- Architecture diagrams

## Project Structure
```
/assets/          - Images, funny memes, logos
/code-examples/   - Code snippets for slides
/diagrams/        - Architecture diagrams
/presentation.pptx - Final presentation
```

## Slide Structure
> TO BE DEVELOPED - see STRUCTURE.md

## Color Palette
**Theme:** Light & techy - good projector contrast
- **Background:** Light (white/off-white)
- **Text:** Dark (near-black)
- **Accent:** Techy colors (could use Symfony green/turquoise or tech blues)

**Suggested Palette:**
- Primary background: `F5F5F5` (off-white)
- Text: `1E1E1E` (near-black)
- Accent 1: `0EA5E9` (sky blue - techy)
- Accent 2: `10B981` (emerald - Symfony-ish)
- Code blocks: `1E293B` (dark slate)

## Technical Stack Covered
- **Symfony framework** - main application framework
- **RAG (Retrieval Augmented Generation)** - architecture pattern
- **pgvector (PostgreSQL)** - vector database for embeddings
- **OpenAI GPT** - LLM for chat responses
- **OpenAI Vision API** - OCR for images
- **Smalot\PdfParser\Parser** - PDF text extraction
- OCR pipeline combining both approaches

## Presentation Format
- **Live demo** included
- 40 minutes total
- Q&A at end

## Key Message
**Understanding RAG** - The audience should leave with a clear understanding of what RAG is and how it works in practice.

## Use Case
- PDF documents
- Images (OCR via Vision API)
- All text content from CMS
- General web content

## Symfony Stack
- **Doctrine ORM** - entity management, pgvector integration
- **Symfony Messenger** - async processing for embeddings/indexing
- **Symfony UX** - frontend components
- **Symfony UX Live Components** - reactive UI for chat
- Custom services for RAG pipeline

## Code Examples Approach
Mix of both:
- High-level overview for architecture
- Deep dive on 1-2 key parts (RAG retrieval? embedding generation?)

## Open Questions
- [ ] Which parts deserve the deep dive?

## Session Log
- **Session 1 (27.1.2026):** Initial setup, brainstorming structure
  - Explored GitHub repo: github.com/janmikes/terlicko.cz
  - Analyzed full codebase (17 AI services, 5 entities)
  - Created STRUCTURE.md with 23 slides
  - Key decisions:
    - Architecture is the STAR (15 min)
    - Individual glossary slides with fun images
    - OCR pipeline deep dive
    - Open source announcement slide
    - Live demo included
