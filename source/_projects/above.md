---
title: Above
icon: drone
url: https://above.trovster.com
era: "Agentic"
date: 2026-08-04
summary: "A showcase for my landscape drone photography."
notes: "Markdown frontmatter and colour palette extracted from photos."
tags:
    - Photography
    - Drone
tools:
    - 11ty, Node
screenshots:
    - image: /img/projects/above/above-1.webp
      alt: "A black website, with a large landscape photograph of a church."
    - image: /img/projects/above/above-2.webp
      alt: "A black website showing photo colours, description, meta and a map."
    - image: /img/projects/above/above-3.webp
      alt: "A black website with 'About' text and two gold buttons."
    - image: /img/projects/above/above-4-map.webp
      alt: "A dark map of Lincolnshire with gold photo pins and numbered clusters."
    - image: /img/projects/above/above-5-360.webp
      alt: "A black website listing 360 aerial photos, starting with Ashby cum Fenby church."
    - image: /img/projects/above/above-6-360-viewer.webp
      alt: "A 360 aerial photo viewer showing Healing church surrounded by trees."
enabled: true
order: 1
---
A collection of aerial photographs taken around Lincolnshire using consumer
drones. Browse the photos, explore them on a map, or drag and rotate the 360
photos. It is built with [11ty](https://www.11ty.dev). The EXIF data is pulled
with exifr, colorthief extracts the colour palette, and BlurHash is used as a
placeholder while photos load.
