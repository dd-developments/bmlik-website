@props(['id', 'title' => 'Vimeo video', 'class' => 'aspect-video w-full overflow-hidden rounded-xl ring-1 ring-neutral-200'])

<div {{ $attributes->merge(['class' => $class]) }}>
    <iframe
        src="https://player.vimeo.com/video/{{ $id }}?autoplay=false&muted=false&loop=false&byline=false&portrait=false&title=false"
        title="{{ $title }}"
        class="h-full w-full"
        allow="autoplay; fullscreen; picture-in-picture"
        loading="lazy"
    ></iframe>
</div>
