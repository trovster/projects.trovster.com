@props(['project'])
@php($screenshots = $project->screenshotList())
@if ($screenshots !== [])
<section {{ $attributes->class(['project__screenshots']) }} aria-labelledby="project-screenshots">
    <h2 id="project-screenshots">Screenshots</h2>

    <div>
        @foreach ($screenshots as $screenshot)
        @php($screenshotId = "project-screenshot-{$loop->iteration}")
        <figure>
            <button
                type="button"
                class="project__screenshot-trigger"
                aria-haspopup="dialog"
                aria-controls="{{ $screenshotId }}"
                popovertarget="{{ $screenshotId }}">
                <x-projects.screenshot-browser :$screenshot />
            </button>

            @if ($screenshot['caption'] !== '')
            <figcaption>{{ $screenshot['caption'] }}</figcaption>
            @endif

            <dialog
                id="{{ $screenshotId }}"
                popover="auto"
                class="project__screenshot-popover popover shadow"
                aria-label="Project screenshot">
                <x-projects.screenshot-browser :$screenshot />

                @if ($loop->count > 1)
                <nav class="project__screenshot-pagination" aria-label="Screenshots" hidden>
                    <button
                        type="button"
                        class="button button--close"
                        popovertarget="project-screenshot-{{ $loop->first ? $loop->count : $loop->index }}"
                        popovertargetaction="show"
                        data-project-screenshot="previous"
                        aria-label="Previous screenshot">
                        <x-icon name="arrow-left-02" />
                    </button>
                    <button
                        type="button"
                        class="button button--close"
                        popovertarget="project-screenshot-{{ $loop->last ? 1 : $loop->iteration + 1 }}"
                        popovertargetaction="show"
                        data-project-screenshot="next"
                        aria-label="Next screenshot">
                        <x-icon name="arrow-right-02" />
                    </button>
                </nav>
                @endif
            </dialog>
        </figure>
        @endforeach
    </div>
</section>

@push('scripts')
    <script type="module" src="{{ vite('source/_assets/js/screenshots.js') }}"></script>
@endpush
@endif
