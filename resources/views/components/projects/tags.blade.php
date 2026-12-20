<ul {{ $attributes->class(['project__tags']) }} aria-label="Project Tags">
    @foreach ($tags as $tag)
    <li>{{ $tag }}</li>
    @endforeach
</ul>
