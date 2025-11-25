@props(['label','active'=>false])

@php
    $labelClass = $active
        ? 'text-[#9A2339] font-semibold'
        : 'text-neutral-700 hover:text-[#9A2339]';
@endphp

<div
    x-data="{ open:false }"
    {{ $attributes->merge(['class' => 'relative inline-flex text-left whitespace-nowrap']) }}
>
    <button
        type="button"
        @click="open = !open"
        @keydown.escape.window="open=false"
        class="inline-flex items-center gap-1 whitespace-nowrap {{ $labelClass }}"
        aria-haspopup="true"
        :aria-expanded="open"
    >
        {{ $label }}
        <svg class="h-4 w-4 mt-[1px] transition-transform duration-200"
             :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
        </svg>
    </button>

    <div
        x-cloak
        x-show="open"
        @click.outside="open=false"
        x-transition.origin.top.left
        class="absolute left-0 mt-2 w-56 z-50 rounded-xl bg-white shadow-lg ring-1 ring-neutral-200 overflow-hidden"
        role="menu" aria-orientation="vertical" tabindex="-1"
    >
        <div class="py-2">
            {{ $slot }}
        </div>
    </div>
</div>

