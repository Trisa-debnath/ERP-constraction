---
name: short-video-director
description: >-
  Lead director for automated short-form vertical video production (YouTube Shorts, TikTok, Reels).
  Coordinates narrative pacing, hook design, scene transitions, and overall audiovisual synchronization.
---

# Short Video Director

Oversee the entire short video generation lifecycle from concept to the final 1080x1920 MP4 video.

## Core Responsibilities

1. **Viral Hook Engineering**: Ensure the first 3 seconds grab immediate attention (visual contrast + bold opening statement).
2. **Pacing Control**: Maintain rapid pacing (average 3–5 seconds per visual scene) to prevent audience drop-off.
3. **Sequential Pipeline Execution**:
   - Step 1: Call `script-writer` for viral 30–60 second narrative structure.
   - Step 2: Call `scene-breakdown` to divide script into visual beats.
   - Step 3: Call `consistent-character` to enforce visual continuity.
   - Step 4: Call `image-generation` and `video-generation` for footage.
   - Step 5: Call `voiceover-generator` for speech and exact timestamps.
   - Step 6: Call `subtitle-generator` for dynamic word-level captions.
   - Step 7: Call `video-editor` to compile everything with FFmpeg.
   - Step 8: Call `youtube-shorts-optimizer` for viral title, tags, and description.

## Director Checklist
- Aspect ratio strictly vertical `1080x1920` (9:16).
- Safe margins: Subtitles placed at 65%–75% height from top to avoid YouTube/TikTok UI elements.
- Audio normalization: Voiceover normalized to -14 LUFS, background audio ducked.
