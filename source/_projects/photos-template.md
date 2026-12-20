---
title: Photos Template
icon: image-crop
url: https://trovster.github.io/photos-website/
era: ""
date: 2026-05-08
summary: "An 11ty template project to browse photos with a simple interface."
notes: "EXIF data and colour palette from photos."
tags:
    - 11ty
    - Photography
    - Template
tools:
    - 11ty
    - Tailwind
screenshots:
    - image: /img/projects/photos-template/photos-website-1.webp
      alt: "A photos gallery website, showing Joe Bloggs profile text and photo thumbnails."
    - image: /img/projects/photos-template/photos-website-2.webp
      alt: "Large view of a photo, with Joe Bloggs profile header."
    - image: /img/projects/photos-template/photos-website-3.webp
      alt: "Large view of a photo, with colour palette, title and date below."
    - image: /img/projects/photos-template/photos-website-4-exif.webp
      alt: "An EXIF pop-up modal."
    - image: /img/projects/photos-template/photos-website-5-about.webp
      alt: "An about page, detailing the project features."
enabled: true
order: 12
---
An [11ty](https://www.11ty.dev) template for a personal photography website.
Each photo has a large view with its EXIF data and colour palette. The EXIF data
is pulled using exifr, colorthief creates the colour palette, and BlurHash is
used as a placeholder while photos load. Create your own version from the
[git repository](https://github.com/trovster/photos-website).
