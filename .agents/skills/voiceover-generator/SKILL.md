---
name: voiceover-generator
description: >-
  Generates studio-quality AI narration and voiceover stems with word-level timestamps.
  Supports zero-cost neural Edge TTS and ElevenLabs API when configured.
---

# Voiceover Generator

Synthesize natural voice narration and extract timestamps for synchronized captions.

## Free Pipeline (Edge Neural TTS - Default)
- CLI Engine: `~/.local/bin/edge-tts`
- High-performing voices:
  - English Male (Viral Documentary): `en-US-ChristopherNeural` or `en-US-GuyNeural`
  - English Female: `en-US-JennyNeural` or `en-US-AriaNeural`
  - Bengali: `bn-BD-PradeepNeural` or `bn-BD-NabanitaNeural`
- Command:
  `edge-tts --voice {voice} --text "{script_text}" --write-media {output.mp3} --write-subtitles {output.vtt}`

## Paid Pipeline (When `ELEVENLABS_API_KEY` is provided)
- Uses ElevenLabs official REST API / SDK with model `eleven_multilingual_v2`.
- Outputs 44.1kHz audio stream and aligns phonetic timestamps.
