@props([
    'href',            // kan 'http…' zijn, of bv. 'dossiers/methodiek.pdf'
    'img',             // 'logo_bmlik.png' of 'nta.jpg' (onder /public/images)
    'imgAlt' => '',
    'title',
    'excerpt' => null,
])

@php
    // IMG onder /public/images
    $imgUrl = str_starts_with($img, 'http') ? $img : asset('images/' . ltrim($img, '/'));

    // HREF: als het géén absolute URL is -> serveer vanuit /public/docs
    // vb. 'dossiers/methodiek.pdf' => asset('docs/dossiers/methodiek.pdf')
    $isAbsolute = preg_match('~^https?://~i', $href) === 1;
    $url = $isAbsolute
        ? $href
        : (str_starts_with($href, '/')
            ? url($href)                               // je gaf zelf al een absolute app-path mee
            : asset('docs/' . ltrim($href, '/')));     // relatieve bestandsnaam onder /public/docs
@endphp

<article class="group flex gap-5 rounded-2xl bg-white ring-1 ring-neutral-200 p-5 hover:shadow-md transition">
    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="shrink-0">
        <figure class="overflow-hidden rounded-xl ring-1 ring-neutral-200 bg-neutral-50 w-[124px] h-[66px] grid place-items-center">
            <img src="{{ $imgUrl }}" alt="{{ $imgAlt }}" class="object-contain max-w-full max-h-full" width="124" height="66" loading="lazy">
        </figure>
    </a>

    <div class="min-w-0 flex-1">
        <h3 class="text-base font-semibold text-neutral-900 leading-snug">
            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="no-underline hover:underline underline-offset-2 text-neutral-900">
                {{ $title }}
            </a>
        </h3>
        @if($excerpt)
            <p class="mt-2 text-sm text-neutral-700 leading-relaxed">{{ $excerpt }}</p>
        @endif
    </div>
</article>

