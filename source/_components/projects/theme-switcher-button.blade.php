<div {{ $attributes->class(['project-theme-switcher']) }} data-project-theme-switcher>
    <button
        id="project-theme-toggle"
        type="button"
        class="button button--toggle project-theme-switcher__toggle"
        data-project-theme-toggle
        aria-expanded="false"
        aria-controls="project-theme-drawer">
        <span>Theme</span>
        <span data-project-theme-current>{{ \App\Support\Themes::ALL[\App\Support\Themes::DEFAULT]["label"] }}</span>
        <x-icon name="chevron-down" />
    </button>
</div>
