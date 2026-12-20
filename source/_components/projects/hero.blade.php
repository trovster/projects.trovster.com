@props(['project'])
<header {{
    $attributes
        ->class(['project__hero', 'project__view-transition'])
        ->style(["--project-view-transition-name: {$project->viewTransitionName()};"])
}}>
    <div>
        <x-projects.meta :icon="$project->icon" :year="$project->year()" />

        <h1 class="project__title">{{ $project->title }}</h1>

        <p class="project__summary">{{ $project->summaryText() }}</p>

        <x-projects.tags :$project />

        @if ($project->url)
        <a href="{{ $project->url }}" rel="external noopener" target="_blank" class="button button--cta">
            Visit project
            <x-icon name="link-square-01" />
        </a>
        @endif
    </div>
</header>
