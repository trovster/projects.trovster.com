@props(['project'])
@php($tools = $project->toolList())
@if ($tools !== '')
<aside {{ $attributes->class(['project__tools']) }}>
    <p>Tools</p>
    <p>{{ $tools }}</p>
</aside>
@endif
