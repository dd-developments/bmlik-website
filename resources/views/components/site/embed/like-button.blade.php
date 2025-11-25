@props([
    'model',          // Eloquent model instance (Post, Comment, ...)
    'route',          // bv: 'posts.like' of 'comments.like'
    'count' => null,  // aantal likes (optioneel, anders: $model->likes_count)
])

@php
    $likes = $count ?? ($model->likes_count ?? 0);
@endphp

<div class="ml-auto">
    <form method="POST" action="{{ route($route, $model) }}">
        @csrf

        <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2
                   text-sm font-medium text-neutral-700 ring-1 ring-neutral-200
                   hover:bg-neutral-50 hover:text-neutral-900 transition">

            {{-- Heart icon --}}
            <svg class="w-5 h-5" viewBox="0 0 24 24" >
                <path d="M12 21s-7.5-4.35-9.75-8.25C.6 9 .9 5.7 3.75 3.75
                        6.15 2.1 9.3 2.85 12 5.55c2.7-2.7 5.85-3.45 8.25-1.8
                        C23.1 5.7 23.4 9 21.75 12.75 19.5 16.65 12 21 12 21z"/>
            </svg>

            <span>Like</span>
            <span class="text-neutral-400">({{ $likes }})</span>
        </button>
    </form>
</div>
