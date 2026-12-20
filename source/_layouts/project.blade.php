<x-layout
    :$page
    :title="$page->metaTitle()"
    :description="$page->summaryText()"
    :image="$page->link() . '/og-image.webp'">

    <article class="project">
        <div class="project__container">
            <aside class="project__side">
                <a href="{{ $page->baseUrl ?: '/' }}" class="button button--back">
                    <x-icon name="arrow-left-02" />
                    Projects
                </a>

                <x-projects.notes :project="$page" />
                <x-projects.era :project="$page" />
                <x-projects.tools :project="$page" />
            </aside>

            <div class="project__main">
                <x-projects.hero :project="$page" class="shadow" />
                <x-projects.screenshots :project="$page" />
                @if (trim($page->getContent()) !== '')
                <div class="project__body">
                    <div>@yield('content')</div>
                </div>
                @endif
            </div>
        </div>
    </article>
</x-layout>
