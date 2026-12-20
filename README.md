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

Locally, Flock serves `build_local/` at https://projects.trovster.test (`flock root build_local`, a PHP site). `.env` needs `APP_URL=https://projects.trovster.test`: it is the local base URL, so share images and canonical links are full URLs, and `npm run dev` serves assets over Flock's certificate. Without `npm run dev`, run `vendor/bin/jigsaw build` after `npm run build`.

## Layout

| Folder | Holds |
| --- | --- |
| `source/` | The pages, images and favicons that are published. `source/_projects/` keeps its underscore: Jigsaw reads a collection from `source/_{name}` and never publishes an underscored folder. |
| `resources/views/` | Blade layouts and component views. |
| `resources/{css,js,fonts,icons}/` | Built by Vite, or read at build time. The stylesheets nest BEM selectors (`&__inner`), which `postcss-nested` flattens. |
| `src/` | PHP: class-based components in `src/View/Components/` (`Projects/Card.php` is `<x-projects.card>`, registered in `bootstrap.php`), helpers in `src/Support/`, and the share-image listener. |

## Content

Each project is a Markdown file in `source/_projects/`, its screenshots in `source/img/projects/{project}/`. Set `enabled: true` to publish it. The home page lists projects by title.

Share images (`og-image.webp` for the home page and each project) are drawn at build time by `src/Listeners/GenerateOgImages.php`.

The colour themes live in `src/Support/Themes.php` (labels, swatches, colour schemes) and `resources/css/project-themes.css` (the colours).

## Icons

Hugeicons is the only icon set and needs no prefix: `icon: film-01` in a project, `<x-icon name="arrow-left-02" />` in a template. Only the icons in use are kept, in `resources/icons/`. Copy new ones from trovster.com's `storage/app/hugeicons/`; a missing or prefixed icon fails the tests.

## Checks

```sh
npm run build    # the tests read a build, so build first
composer test    # PHPUnit
composer lint    # Duster (`composer fix` to fix)
composer rector  # Rector, dry run
```

## Deployment

Pushing to `main` runs `.github/workflows/deploy.yml`: the checks, then a deploy to GitHub Pages. Enable Pages, with "GitHub Actions" as the source, before the first push: the workflow asks Pages for the site's URL and builds every link from it.

Without a custom domain the site is served from a sub-folder, https://trovster.github.io/projects.trovster.com/. Add `projects.trovster.com` as the custom domain, point its DNS at GitHub, then re-run the workflow: links follow the new URL, and GitHub redirects the sub-folder to the domain. Locally, and for tests, the base URL comes from `config.php` and `config.testing.php`.
