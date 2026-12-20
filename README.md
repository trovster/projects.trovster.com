# projects.trovster.com

Projects, packages, and experiments by Trevor Morris. A static site built with [Jigsaw](https://jigsaw.tighten.com) and deployed to GitHub Pages.

## Requirements

- PHP 8.5 with GD
- Node, the version in `.nvmrc`

## Development

```sh
composer install
npm install
npm run dev     # Vite with live reload; Jigsaw rebuilds build_local/
npm run build   # Vite, then `jigsaw build production` into build_production/
```

Locally, Flock serves `build_local/` at https://projects.trovster.test (`flock root build_local`, a PHP site). `.env` needs `APP_URL=https://projects.trovster.test` so `npm run dev` serves assets over Flock's certificate. Without `npm run dev`, run `vendor/bin/jigsaw build` after `npm run build`.

## Content

Each project is a Markdown file in `source/_projects/`, its screenshots in `source/img/projects/{project}/`. Set `enabled: true` to publish it. The home page lists projects by title.

Share images (`og-image.webp` for the home page and each project) are drawn at build time by `src/Listeners/GenerateOgImages.php`.

The colour themes live in `src/Support/Themes.php` (labels, swatches, colour schemes) and `source/_assets/css/project-themes.css` (the colours).

## Icons

Hugeicons is the only icon set and needs no prefix: `icon: film-01` in a project, `<x-icon name="arrow-left-02" />` in a template. Only the icons in use are kept, in `source/_assets/icons/`. Copy new ones from trovster.com's `storage/app/hugeicons/`; a missing or prefixed icon fails the tests.

## Checks

```sh
npm run build    # the tests read a build, so build first
composer test    # PHPUnit
composer lint    # Duster (`composer fix` to fix)
composer rector  # Rector, dry run
```

## Deployment

Pushing to `main` runs `.github/workflows/deploy.yml`: the checks, then a deploy to GitHub Pages. In the repository settings, Pages uses "GitHub Actions" as the source and `projects.trovster.com` as the custom domain.
