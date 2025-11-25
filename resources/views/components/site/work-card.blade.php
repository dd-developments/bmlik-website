@props([
'title',
'img'     => null,          // bv. 'werking/thema1.jpg' onder /public/images
'imgAlt'  => '',
'wanted'  => null,          // string of html (voor “Gezocht”)
])

@php
$imgUrl = $img
? (str_starts_with($img,'http') ? $img : asset('images/'.ltrim($img,'/')))
: null;
$brand = '#9A2339'; // signature red
@endphp

<article class="rounded-2xl ring-1 ring-neutral-200 bg-white overflow-hidden">
    @if($imgUrl)
    <img src="{{ $imgUrl }}" alt="{{ $imgAlt }}"
         class="w-full h-40 object-cover" loading="lazy" width="640" height="360">
    @endif

    <div class="p-4 sm:p-5">
        {{-- Subtitel in rood --}}
        <h2 class="text-base sm:text-lg font-semibold tracking-tight"
            style="color: {{ $brand }};">
            {{ $title }}
        </h2>

        <div class="prose prose-neutral max-w-none text-sm leading-relaxed mt-2">
            {{ $slot }}
        </div>

        @if($wanted)
        {{-- RODE GEZOCHT-BANNER (compact) --}}
        <div class="mt-3 rounded-xl px-3 py-2 text-sm font-medium"
             style="background: {{ $brand }}; color: #fff;">
            {!! $wanted !!}
        </div>
        @endif
    </div>
</article>

