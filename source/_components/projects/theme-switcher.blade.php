<div
    {{ $attributes->class(['project-theme-switcher-drawer'])->merge(['id' => 'project-theme-drawer']) }}
    data-project-theme-drawer
    aria-labelledby="project-theme-drawer-title"
    aria-hidden="true"
    inert>
    <div class="project-theme-switcher-drawer__clip">
        <div class="project-theme-switcher-drawer__inner">
            <div class="project-theme-switcher-drawer__header">
                <h2 id="project-theme-drawer-title">Select a theme…</h2>

                <button
                    type="button"
                    class="button button--close project-theme-switcher-drawer__close"
                    data-project-theme-close
                    aria-label="Close theme switcher">
                    <x-icon name="x" />
                </button>
            </div>

            <div class="project-theme-switcher__options" aria-label="Project Colour Palettes">
                @foreach (\App\Support\Themes::ALL as $key => $theme)
                    <button
                        type="button"
                        class="project-theme-switcher__option"
                        data-project-theme-option="{{ $key }}"
                        data-project-theme="{{ $key }}"
                        aria-pressed="{{ $key === \App\Support\Themes::DEFAULT ? 'true' : 'false' }}">
                        <span class="project-theme-switcher__label">{{ $theme['label'] }}</span>
                        <span class="project-theme-switcher__swatches" aria-hidden="true">
                            @foreach ($theme['swatches'] as $swatch)
                                <span
                                    class="project-theme-switcher__swatch"
                                    style="--project-theme-swatch: {{ $swatch }}; z-index: {{ $loop->count - $loop->index }};"></span>
                            @endforeach
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
