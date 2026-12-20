@props(['project'])
@php($tags = $project->tagList())
@if ($tags !== [])
<ul {{ $attributes->class(['project__tags']) }} aria-label="Project Tags">
    @foreach ($tags as $tag)
    <li>{{ $tag }}</li>
    @endforeach
</ul>
@endif
