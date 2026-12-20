<div
    {{ $attributes->class(['project-about-popover', 'popover'])->merge(['id' => 'project-about-popover']) }}
    popover="auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="project-about-popover-title">
    <div class="project-about-popover__shadow popover shadow">
        <div class="project-about-popover__panel">
            <div class="project-about-popover__header">
                <h2 id="project-about-popover-title">Colophon</h2>
                <button
                    type="button"
                    class="button button--close"
                    popovertarget="project-about-popover"
                    popovertargetaction="hide"
                    aria-label="Close">
                    <x-icon name="x" />
                </button>
            </div>

            <div class="project-about-popover__body prose">
                <p>
                    The content on this website is driven by Markdown files, built into a static site with
                    <a href="https://jigsaw.tighten.com" target="_blank" rel="noopener noreferrer">Jigsaw</a>.
                    It started life inside my <a href="https://www.trovster.com">primary website</a>.
                </p>

                <p>
                    An LLM was prompted to build the skeleton of the HTML, CSS, and JavaScript.
                    I refactored the code into blade components and tweaked some of the HTML/CSS.
                </p>

                <p>
                    This projects uses <a href="https://www.happyhues.co" target="_blank" rel="noopener noreferrer">Happy Hues</a>
                    for the colour themes. The <a href="https://hugeicons.com" target="_blank" rel="noopener noreferrer">Hugeicons</a>
                    set is used for project symbols, navigation actions, and interface details.
                    The theme switcher is inspired by
                    <a href="https://mxb.dev" target="_blank" rel="noopener noreferrer">Max Böck</a>’s website.
                </p>
            </div>
        </div>
    </div>
</div>
