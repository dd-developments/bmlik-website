@props(['href' => '#', 'active' => false])

@php
    $base = 'inline-flex items-center whitespace-nowrap text-sm font-medium transition';
    $state = $active
        ? 'text-[#9A2339] font-semibold underline underline-offset-8 decoration-2'
        : 'text-neutral-700 hover:text-[#9A2339]';
@endphp

<a href="{{ $href }}"
    {{ $attributes->merge(['class' => "$base $state"]) }}>
    {{ $slot }}
</a>
