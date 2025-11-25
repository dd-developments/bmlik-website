@props([
    'title',
    'img'        => null,       // bv. 'werking/thema1.jpg' (onder /public/images)
    'imgAlt'     => '',
    'reverse'    => false,      // zet afbeelding links op grote schermen
    'eyebrow'    => null,       // optioneel mini-label boven titel
])

@php
    $imgUrl = $img
        ? (str_starts_with($img,'http') ? $img : asset('images/'.ltrim($img,'/')))
        : null;
@endphp

<section class="py-10 sm:py-12 border-b border-neutral-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-8 items-start {{ $reverse ? 'lg:[&>div:first-child]:order-2' : '' }}">
            {{-- Tekst --}}
            <div class="lg:col-span-2">
                @if($eyebrow)
                    <span class="inline-flex items-center rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700 ring-1 ring-neutral-200">{{ $eyebrow }}</span>
                @endif

                <h2 class="mt-2 text-xl sm:text-2xl font-semibold tracking-tight text-neutral-900">
                    {{ $title }}
                </h2>

                <div class="prose prose-neutral max-w-none mt-4">
                    {{ $slot }}
                </div>

                @isset($callout)
                    <div class="mt-4 rounded-xl bg-red-50 text-red-800 ring-1 ring-red-200 p-4 text-sm leading-relaxed">
                        {{ $callout }}
                    </div>
                @endisset
            </div>

            {{-- Afbeelding --}}
            @if($imgUrl)
                <div class="lg:col-span-1">
                    <figure class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-neutral-50">
                        <img src="{{ $imgUrl }}" alt="{{ $imgAlt }}"
                             class="w-full h-64 sm:h-72 object-cover" loading="lazy" width="696" height="522">
                    </figure>
                </div>
            @endif
        </div>
    </div>
</section>
