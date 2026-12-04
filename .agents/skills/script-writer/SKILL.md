---
name: script-writer
description: >-
  Writes high-retention, engaging scripts tailored for 30 to 60-second vertical videos.
  Focuses on the Hook-Retain-Payoff framework and conversational tone.
---

# Script Writer

Craft high-retention screenplays for vertical short-form video formats.

## The 3-Act Short Formula (30 Seconds / ~65-75 Words)

1. **The Hook (0:00 - 0:03, ~8 words)**:
   - Challenge conventional wisdom, state an impossible paradox, or ask a shocking question.
   - Example: *"What if the pyramids were built upside down?"*

2. **The Build & Escalation (0:03 - 0:22, ~45 words)**:
   - Deliver 3 rapid escalating data points or visual shifts.
   - Keep sentences punchy (max 8-12 words per sentence).

3. **The Payoff / Twist & Loop (0:22 - 0:30, ~15 words)**:
   - Deliver the core revelation and a seamless loop back to the hook.

## Output Format
Each generated script must output structured JSON:
```json
{
  "topic": "Topic Name",
  "target_duration_seconds": 30,
  "estimated_word_count": 70,
  "full_text": "...",
  "scenes": [
    {"scene_id": 1, "text": "...", "duration": 4.5},
    {"scene_id": 2, "text": "...", "duration": 4.5}
  ]
}
```
