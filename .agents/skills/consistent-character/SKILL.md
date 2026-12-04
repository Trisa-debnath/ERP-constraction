---
name: consistent-character
description: >-
  Ensures visual, face, clothing, and aesthetic consistency across multiple AI generated scenes.
  Injects character DNA tokens and negative prompt constraints.
---

# Consistent Character

Maintain character identity, apparel, ethnicity, age, and style across all scenes.

## Character DNA Template

Define persistent attributes at the start of generation:
- **Identifier**: `[Name/Role]` (e.g. `Maya, 28yo astrobiologist`)
- **Facial DNA**: `angular jawline, freckles across nose, messy copper auburn hair tied back in a low bun, hazel green eyes`
- **Wardrobe DNA**: `tactical weathered beige flight jacket with orange safety patches over a charcoal turtleneck`
- **Style Anchor**: `35mm film photograph, shallow depth of field, photorealistic, Unreal Engine 5 render style`

## Rules
1. Prepend the full Character DNA to every scene prompt featuring the character.
2. Maintain consistent lighting temperature across sequential cuts.
3. Use negative prompts: `distorted face, deformed hands, extra fingers, cartoonish, oversaturated, blurry`.
