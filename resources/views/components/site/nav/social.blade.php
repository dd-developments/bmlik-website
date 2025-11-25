@props([
    'label' => 'Social',
    'kind' => null, // facebook | linkedin | vimeo
])

@php
    $icons = [
        'facebook' => '<path d="M18 10a8 8 0 10-9.25 7.9v-5.6H6.7V10h2.05V8.25c0-2.02 1.2-3.14 3.04-3.14.88 0 1.8.16 1.8.16v1.98h-1.01c-1 0-1.31.62-1.31 1.26V10h2.23l-.36 2.3h-1.87v5.6A8 8 0 0018 10z"/>',
        'linkedin' => '<path d="M4.98 3.5a2 2 0 11-.01 4.01 2 2 0 01.01-4.01zM3 8.98h3.96V21H3V8.98zM10.5 8.98h3.8v1.64h.06c.53-1 1.83-2.05 3.76-2.05 4.02 0 4.76 2.64 4.76 6.08V21h-3.96v-5.55c0-1.32-.03-3.01-1.84-3.01-1.84 0-2.12 1.43-2.12 2.91V21H10.5V8.98z"/>',
        'vimeo' => '<path d="M21 8.5c-.1 2.3-1.7 5.5-4.8 9.4-3.2 4-5.9 6-8.1 6-1.4 0-2.6-1.3-3.5-3.9L2.3 12c-.9-3-1.9-3.9-2.9-3.9-.2 0-.9.4-2 1.2L0 7.1c1.5-1.3 3-2.6 4.4-3.9C6.3 1.6 7.7.8 8.8.7c2.6-.2 4.2 1.5 4.8 5.1.6 3.9 1.1 6.3 1.4 7.2.8 2.5 1.7 3.7 2.7 3.7.8 0 1.9-1.2 3.3-3.7 1.4-2.5 2.2-4.4 2.3-5.7.2-2.1-1.2-3.2-3.9-2.1 1.3-4.3 3.7-6.3 7.3-6.1 2.7.1 4 1.8 3.9 5.4z"/>',
    ];

    $svg = $icons[$kind] ?? null;
@endphp

<a
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center p-2 rounded-full hover:bg-neutral-100 transition text-neutral-700 hover:text-[#9A2339]'
    ]) }}
    aria-label="{{ $label }}"
>
    @if($svg)
        <svg viewBox="0 0 24 24" class="w-5 h-5 fill-current" aria-hidden="true">
            {!! $svg !!}
        </svg>
    @else
        {{-- fallback: geen bol meer --}}
        <span class="text-xs font-medium">{{ $label }}</span>
    @endif
</a>
