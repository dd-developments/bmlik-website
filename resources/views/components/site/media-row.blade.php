@props([
    'title',
    'img',               // bv. 'werking/thema1.jpg' (onder /public/images)
    'imgAlt'   => '',
    'reverse'  => false, // image rechts?
    'wanted'   => null,  // HTML/string voor GEZOCHT-banner (optioneel)
])

@php
    $brand  = '#9A2339'; // BMLIK rood
    $imgUrl = str_starts_with($img, 'http') ? $img : asset('images/'.ltrim($img,'/'));
@endphp

<section class="py-6 sm:py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 items-start {{ $reverse ? 'md:[&>div:first-child]:order-2 md:[&>figure]:order-1' : '' }}">
            {{-- Afbeelding --}}
            <figure class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-neutral-50">
                <img src="{{ $imgUrl }}" alt="{{ $imgAlt }}"
                     class="w-full h-64 md:h-72 object-cover" loading="lazy">
            </figure>

            {{-- Tekst --}}
            <div>
                <h2 class="text-xl sm:text-2xl font-semibold tracking-tight" style="color: {{ $brand }};">
                    {{ $title }}
                </h2>

                <div class="prose prose-neutral max-w-none text-sm sm:text-base mt-3">
                    {{ $slot }}
                </div>

                @if($wanted)
                    <div class="mt-4 rounded-xl px-4 py-3 text-sm sm:text-base font-medium text-white"
                         style="background: {{ $brand }};">
                        {!! $wanted !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
