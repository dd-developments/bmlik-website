@props([
    'title', 'href', 'excerpt' => null, 'thumb' => null, 'source' => null
])
<article class="group rounded-2xl ring-1 ring-neutral-200 bg-white hover:shadow-md transition p-5 flex gap-4">
    <div class="shrink-0">
@if($thumb)
            <img src="{{ $thumb }}" alt="" class="w-28 h-14 object-contain rounded-md ring-1 ring-neutral-200 bg-neutral-50">
@else
            <div class="w-28 h-14 rounded-md ring-1 ring-neutral-200 bg-neutral-50"></div>
@endif
    </div>
    <div class="min-w-0 flex-1">
        <h3 class="text-base font-semibold leading-tight">
            <a href="{{ $href }}" target="_blank" class="underline decoration-transparent group-hover:decoration-current">
                {{ $title }}
            </a>
        </h3>
@if($source)
            <p class="text-xs text-neutral-500 mt-0.5">{{ $source }}</p>
@endif
        @if($excerpt)
            <p class="text-sm text-neutral-700 mt-2 line-clamp-3">{{ $excerpt }}</p>
@endif
        <div class="mt-3">
            <a href="{{ $href }}" target="_blank"
               class="inline-flex items-center gap-2 text-sm font-medium text-white bg-[#A11E3A] hover:bg-[#8f1a33] px-3 py-1.5 rounded-lg">
Bekijk PDF
<svg viewBox="0 0 20 20" class="w-4 h-4" fill="currentColor"><path d="M12.293 5.293a1 1 0 011.414 0l3 3a.997.997 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L13.586 10H5a1 1 0 110-2h8.586l-1.293-1.293a1 1 0 010-1.414z"/></svg>
            </a>
        </div>
    </div>
</article>
