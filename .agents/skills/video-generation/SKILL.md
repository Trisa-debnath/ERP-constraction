---
name: video-generation
description: >-
  Produces video clips with dynamic motion.
  Supports zero-cost Ken Burns cinematic camera motion in FFmpeg, and Kling AI / Google Veo API when configured.
---

# Video Generation

Convert static scene images or prompts into animated motion clips.

## Free Pipeline (FFmpeg Cinematic Ken Burns Motion)
To achieve zero-cost, instant, 60fps/25fps vertical motion without GPU or paid credits:
- **Push-In (Zoom)**:
  `ffmpeg -loop 1 -i scene.jpg -vf "scale=8000:-1,zoompan=z='min(zoom+0.0015,1.25)':d={frames}:x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':s=1080x1920:fps=25" -t {duration} -c:v libx264 -pix_fmt yuv420p clip.mp4`
- **Pan-Down / Pan-Up**:
  Simulates sweeping camera motion along vertical axes.

## Paid Pipeline (When `KLING_ACCESS_KEY` or `GOOGLE_VEO_KEY` is provided)
- Dispatches Image-to-Video tasks to Kling AI API (`/v1/videos/image2video`) or Google Veo API.
- Polls for completion and downloads the generated MP4 clip.
