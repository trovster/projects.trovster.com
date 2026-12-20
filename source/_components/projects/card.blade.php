@props(['project'])
@php($tags = $project->tagList())
<article {{
    $attributes
        ->class(['project', 'project--card', 'project__view-transition'])
        ->style(["--project-view-transition-name: {$project->viewTransitionName()};"])
}}>
    <a href="{{ $project->link() }}">
        <x-projects.meta :icon="$project->icon" :year="$project->year()" />

        <h2 class="project__title">{{ $project->title }}</h2>
        <p class="project__summary">{{ $project->summaryText() }}</p>

        <div>
            @if ($tags !== [])
            <ul class="project__tags" aria-label="Project Tags">
                @foreach ($tags as $tag)
                <li>{{ $tag }}</li>
                @endforeach
            </ul>
            @endif

            <span class="button button--cta button--link">
                View Project
                <x-icon name="arrow-right-02" />
            </span>
        </div>
    </a>
</article>
