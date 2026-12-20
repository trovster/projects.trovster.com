---
title: F1 Circuits
icon: racing-flag
url: https://f1-circuits.trovster.com
era: "Agentic"
date: 2026-12-14
summary: "Every Formula One circuit, current, former and future, drawn on a dot grid with horizontal lines, vertical lines and quarter circles."
notes: "Each layout morphs into the next one."
tags:
    - Interactive
    - LLM
    - SVG
tools:
    - TypeScript
    - Vite
screenshots:
    - image: /img/projects/f1-circuits/f1-circuits-1-light.webp
      alt: "Circuit de Monaco drawn as a black line on a light dot grid, in the light colour scheme."
    - image: /img/projects/f1-circuits/f1-circuits-2-light-interlagos.webp
      alt: "Autódromo José Carlos Pace in São Paulo drawn as a black line on a light dot grid, an anti-clockwise current circuit."
    - image: /img/projects/f1-circuits/f1-circuits-3-dark.webp
      alt: "Silverstone Circuit drawn as a white line on a dark dot grid, above its length, turns, direction and a short history."
    - image: /img/projects/f1-circuits/f1-circuits-4-dark-adelaide.webp
      alt: "The former Adelaide Street Circuit drawn as a white line on a dark dot grid, above its length, turns and direction."
    - image: /img/projects/f1-circuits/f1-circuits-5-index.webp
      alt: "The Index dialog, showing the current calendar as a grid of circuit thumbnails, with search, status and country filters."
    - image: /img/projects/f1-circuits/f1-circuits-6-keys.webp
      alt: "Suzuka International Racing Course, a figure of eight, with the keyboard shortcuts popover open."
    - image: /img/projects/f1-circuits/f1-circuits-7-mobile.webp
      alt: "F1 Circuits on mobile, showing Circuit de Spa-Francorchamps above its details."
      enabled: false
enabled: true
order: 25
---
Every Formula One circuit, current, former and future, drawn with the rules of
[minimator](https://github.com/maxwellito/minimator): horizontal lines,
vertical lines and quarter circles on a dense dot grid. Each track is a short
“turtle” path that starts on the start/finish line and must return there facing
the same way.

Move between the 78 circuits with the arrow keys or the previous and next
buttons, and each layout morphs into the next. The index lists every circuit as
a thumbnail, filterable by status and country, and each track shows its length,
turns, direction and scale, with a link to Wikipedia and an SVG download. It is
built with TypeScript and Vite.
