<div {{ $attributes }} data-top>
    <a href="#projects" class="button button--top" aria-label="Back to the Top">
        <x-icon name="arrow-up-02" />
    </a>
</div>

@pushOnce('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const displayDistance = 400;
        const topButton = document.querySelector('[data-top] > a');

        if (!topButton) return;

        const toggleVisibility = () => {
            document.documentElement.classList.toggle('scrolled', window.scrollY > displayDistance);
        };

        window.addEventListener('scroll', toggleVisibility, { passive: true });

        toggleVisibility();
    });
</script>
@endPushOnce
