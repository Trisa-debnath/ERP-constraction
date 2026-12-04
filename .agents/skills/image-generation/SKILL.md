---
name: image-generation
description: >-
  Generates photorealistic vertical images for video production.
  Supports zero-cost high-resolution generators and handles Gemini Imagen 3 when API keys are provided.
---

# Image Generation

Generate 1080x1920 vertical base visuals for short video scenes.

## Free Pipeline (Default)
Uses zero-cost high-performance neural synthesis (e.g., Pollinations Flux/SDXL endpoint or Antigravity image generator):
- Endpoint format: `https://image.pollinations.ai/prompt/{encoded_prompt}?width=1080&height=1920&nologo=true&seed={seed}`
- Automatically saves images to `ai_video_engine/scenes/scene_{id}.jpg`.

## Paid Pipeline (When `GEMINI_API_KEY` is provided)
- Uses Gemini Imagen 3 API endpoint via the `google-genai` SDK.
- Enforces aspect ratio `9:16`.
