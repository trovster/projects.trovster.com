@props(['project'])
@php($era = $project->eraName())
@if ($era !== '')
<aside {{ $attributes->class(['project__era']) }}>
    <p>Era</p>
    <p>{{ $era }}</p>
</aside>
@endif
