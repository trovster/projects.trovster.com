@props(['project'])
@php($notes = $project->notesText())
@if ($notes !== '')
<aside {{ $attributes->class(['project__note']) }}>
    <p>Note</p>
    <p>{{ $notes }}</p>
</aside>
@endif
