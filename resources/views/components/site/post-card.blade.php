@props(['post'])

<a href="{{ route('posts.show', $post->slug) }}"
   class="group block rounded-2xl overflow-hidden bg-white ring-1 ring-neutral-200 shadow-sm hover:shadow-md transition">

    {{-- Thumbnail --}}
    <div class="aspect-[3/4] w-full bg-neutral-100 ">
        <img
            src="{{ $post->coverUrl('thumb') }}"
            alt="{{ $post->title }}"
            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
            loading="lazy"
        >
    </div>

    {{-- Content --}}
    <div class="p-4 space-y-2">
        {{-- Category + Date --}}
        <div class="flex items-center gap-2 text-xs text-brand-700">
            @if($post->category)
                <span class="font-semibold">{{ $post->category->title }}</span>
            @endif

            <span class="opacity-60">•</span>

            <span>{{ $post->published_at?->format('d/m/Y') }}</span>
        </div>

        {{-- Title --}}
        <h3 class="text-lg font-semibold text-brand-900 group-hover:underline leading-tight">
            {{ $post->title }}
        </h3>

        {{-- Teaser --}}
        <p class="text-sm text-neutral-700 leading-snug">
            {{ $post->teaser(140) }}
        </p>

        {{-- Lees meer --}}
        <div class="pt-2">
            <span class="inline-flex items-center text-sm font-medium text-brand-900 group-hover:underline">
                Lees meer →
            </span>
        </div>
    </div>
</a>
