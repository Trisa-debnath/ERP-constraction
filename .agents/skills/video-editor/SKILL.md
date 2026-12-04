---
name: video-editor
description: >-
  Assembles video scenes, voiceover audio, background music, and subtitles into a cohesive 1080x1920 MP4 video.
  Leverages optimized FFmpeg pipelines to minimize memory footprint.
---

# Video Editor

Assemble multi-scene visual clips, voiceover narration, and subtitle overlays using FFmpeg.

## Assembly Pipeline

1. **Scene Concatenation**:
   Combine scene clips seamlessly using FFmpeg filter complex or concat demuxer:
   `ffmpeg -f concat -safe 0 -i scenes.txt -c copy scenes_combined.mp4`

2. **Audio Merging & Normalization**:
   Merge voiceover track and duck background music (-18dB under speech):
   `[1:a]volume=1.0[voice];[2:a]volume=0.15[bgm];[voice][bgm]amix=inputs=2:duration=first[aout]`

3. **Subtitle Hardcoding & Final Render**:
   Burn `.ass` subtitles directly with H.264 video codec and AAC audio:
   `ffmpeg -y -i scenes_combined.mp4 -i voiceover.mp3 -vf "subtitles=captions.ass:fontsdir=/usr/share/fonts" -c:v libx264 -preset fast -crf 22 -c:a aac -b:a 192k -shortest final_short.mp4`
