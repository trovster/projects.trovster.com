@props(['icon' => null, 'year' => null])
<div {{ $attributes->class(['project__meta']) }}>
    @if ($year)
    <div class="project__meta-info">
        @if ($year)
        <p class="project__year">{{ $year }}</p>
        @endif
    </div>
    @endif

    <span class="project__icon">
        <x-icon :name="$icon ?: 'three-d-view'" />
    </span>
</div>
