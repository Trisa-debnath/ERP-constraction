# AI Short Video Production Agent Context & Guidelines

## Overview
This workspace is equipped with a complete, fully automated, and 100% free AI Short Video Production pipeline designed for 1080x1920 vertical videos (YouTube Shorts, TikTok, Reels).

## Installed Tools & Paths
- **FFmpeg & FFprobe**: `~/.local/bin/ffmpeg` and `~/.local/bin/ffprobe`
- **Neural Voiceover (Edge TTS)**: `~/.local/bin/edge-tts` (zero-cost, word timestamps)
- **Sequential Thinking MCP**: Configured in `~/.gemini/config/mcp_config.json`
- **Automation Pipeline Script**: `/home/user/project/construction_mirror/ai_video_engine/pipeline.py`

## Video Creation Flow
When the user asks to generate a short video:
1. Formulate the viral hook, story, and screenplay using `short-video-director` and `script-writer`.
2. Break into 4-6 visual scenes (3-5s each) via `scene-breakdown` and `consistent-character`.
3. Synthesize voiceover audio and timestamped subtitles with `voiceover-generator`.
4. Generate scene visuals (`image-generation`) and apply Ken Burns camera motion (`video-generation`).
5. Compose and burn-in styled ASS/SRT subtitles with `video-editor` using FFmpeg.
6. Provide viral metadata (Title, Tags, Description) using `youtube-shorts-optimizer`.
