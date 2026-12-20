@props(['screenshot'])
<span {{ $attributes->class(['project__screenshot-browser']) }}>
    <span class="project__screenshot-browser__bar">
        <span class="project__screenshot-browser__dots" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </span>

    <span class="project__screenshot-browser__viewport">
        <img src="{{ $screenshot['image'] }}" alt="{{ $screenshot['alt'] }}" loading="lazy" height="800" width="800" />
    </span>
</span>
