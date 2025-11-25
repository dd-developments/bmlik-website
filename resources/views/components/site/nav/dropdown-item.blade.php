@props(['href' => '#', 'active' => false])

@php
    $cls = $active
        ? 'text-[#9A2339] bg-neutral-50'
        : 'text-neutral-700 hover:bg-neutral-50 hover:text-[#9A2339]';
@endphp

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => "block px-4 py-2 text-sm $cls"]) }}
   role="menuitem" tabindex="-1">
    {{ $slot }}
</a>
