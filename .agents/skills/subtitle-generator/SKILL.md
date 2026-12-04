---
name: subtitle-generator
description: >-
  Creates high-impact, synchronized karaoke-style vertical subtitles (.srt and .ass).
  Formats text with bold fonts, contrast outlines, and animated word highlights.
---

# Subtitle Generator

Generate animated, readable captions optimized for mobile short video formats.

## Subtitle Styling Best Practices
- **Format**: Advanced SubStation Alpha (`.ass`) or `.srt`.
- **Typography**: Bold, heavy sans-serif (Impact, Arial Black, Montserrat ExtraBold, Trebuchet MS).
- **Positioning**: Center-bottom at `MarginV=280` (safe zone above Shorts UI titles and buttons).
- **Colors**:
  - Primary text: Bright White (`&H00FFFFFF`) or Canary Yellow (`&H0000FFFF`).
  - Outline: 4px solid black border (`&H00000000`) for high contrast against any background.
  - Active word highlight: Vivid Green or Gold.

## ASS Style Definition Header
```ini
[V4+ Styles]
Format: Name, Fontname, Fontsize, PrimaryColour, SecondaryColour, OutlineColour, BackColour, Bold, Italic, Underline, StrikeOut, ScaleX, ScaleY, Spacing, Angle, BorderStyle, Outline, Shadow, Alignment, MarginL, MarginR, MarginV, Encoding
Style: ShortsDefault,Arial,20,&H00FFFFFF,&H000000FF,&H00000000,&H00000000,-1,0,0,0,100,100,0,0,1,3,0,2,20,20,160,1
```
