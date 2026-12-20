@props(['page', 'title' => null, 'description' => null, 'image' => null, 'class' => ''])
@php($title ??= $page->title)
@php($description ??= $page->description)
<!doctype html>
<html lang="{{ $page->language }}" class="no-js">
    <head>
        <meta charset="utf-8" />

        <meta name="author" lang="en" content="{{ $page->author }}" />
        <meta name="language" content="{{ $page->language }}" />
        <meta name="robots" content="index,follow" />
        <meta name="revisit-after" content="28 days" />
        <meta http-equiv="imagetoolbar" content="no" />
        <meta name="viewport" content="width=device-width,initial-scale=1.0" />
        <meta name="theme-color" content="#4fc4cf" />
        <meta name="color-scheme" content="light dark" />

        <title>{{ $title }}</title>

        <script>
            document.documentElement.classList.replace('no-js', 'js');
        </script>

        <x-projects.theme-switcher-scripts />

        <x-meta :$page :$title :$description :image="$image ?? $page->baseUrl . '/og-image.webp'" generated />

        <link rel="me" href="{{ $page->mastodon }}" />

        <x-favicon />

        @viteRefresh()
        <link rel="stylesheet preload" href="{{ vite('source/_assets/css/project-themes.css') }}" as="style" />
        <link rel="stylesheet preload" href="{{ vite('source/_assets/css/projects.css') }}" as="style" />

        @stack('head')
    </head>

    <body id="projects" class="{{ trim("projects-layout {$class}") }}">
        <div id="wrapper">
            <x-projects.theme-switcher />

            <header>
                <div>
                    <a href="{{ $page->baseUrl ?: '/' }}" class="logo">
                        <span>
                            TM
                        </span>
                        <span>
                            Projects
                        </span>
                    </a>

                    <x-projects.theme-switcher-button />

                    <a href="{{ $page->mainUrl }}" rel="me external">
                        trovster.com
                    </a>
                </div>
            </header>

            <main id="content">
                {{ $slot }}
            </main>

            <footer>
                <div>
                    <span class="by">Projects by {{ $page->author }}</span>
                    <button
                        type="button"
                        class="project-about-popover__trigger"
                        popovertarget="project-about-popover">
                        Colophon
                    </button>
                </div>
            </footer>
        </div>

        <x-projects.colophon />
        <x-projects.top />

        <script type="module" src="{{ vite('source/_assets/js/theme.js') }}"></script>
        @stack('scripts')
    </body>
</html>
