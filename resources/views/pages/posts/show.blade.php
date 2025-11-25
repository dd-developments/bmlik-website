<x-site.layout :title="$post->title" section="news">

    {{-- Header + Icon --}}
    <x-site.section-header section="Nieuws" :title="$post->title" />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

        {{-- Titel + meta + share --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="space-y-1">
                {{-- Publication info --}}
                <p class="text-sm text-neutral-700">
                    <span class="text-lg font-semibold text-neutral-900">
                        Geplaatst {{ $post->published_at?->diffForHumans() ?? 'recent' }}
                    </span>
                    — {{ $post->views ?? 0 }} weergaven
                </p>

                {{-- Category --}}
                @if($post->category)
                    <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-0.5
                                 text-xs font-medium text-brand-800 ring-1 ring-brand-200">
                        {{ $post->category->title }}
                    </span>
                @endif
            </div>

            {{-- Share buttons rechts --}}
            @if(View::exists('components.site.share-buttons'))
                <div class="shrink-0 sm:pt-1">
                    <x-site.share-buttons
                        :url="route('posts.show', $post)"
                        :title="$post->title"
                    />
                </div>
            @endif

        </header>

        {{-- Cover image --}}
        @php
            $cover = asset("images/posts/{$post->id}/cover.png");
        @endphp

        @if(file_exists(public_path("images/posts/{$post->id}/cover.png")))
            <figure class="rounded-2xl overflow-hidden ring-1 ring-neutral-200 shadow-sm bg-bmlik-red">
                <img
                    src="{{ $cover }}"
                    class="w-full aspect-[16/9] object-contain bg-brand"
                    alt="{{ $post->title }}"
                    loading="eager"
                >
            </figure>
        @endif

        {{-- Content --}}
        <article class="prose prose-neutral max-w-none leading-7
                        prose-p:my-5 prose-ul:my-5 prose-ol:my-5
                        prose-h2:mt-10 prose-h3:mt-8 dark:prose-invert">
            {!! $post->content !!}
        </article>

        {{-- Footer actions --}}
        <footer class="pt-6 border-t border-neutral-200">
            <div class="flex flex-wrap items-center gap-3 text-sm text-neutral-600">

                {{-- Views --}}
                <div class="inline-flex items-center gap-2">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                        <circle cx="12" cy="12" r="3" stroke-width="1.5"/>
                    </svg>
                    <span>{{ $post->views ?? 0 }} weergaven</span>
                </div>

                <span class="text-neutral-300">•</span>

                {{-- Comments count --}}
                <a href="#comments" class="inline-flex items-center gap-2 hover:text-neutral-900">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M7 8h10M7 12h6m-1 8l-4-4H5a3 3 0 01-3-3V6a3 3 0 013-3h14a3 3 0 013 3v7a3 3 0 01-3 3h-3l-4 4z"/>
                    </svg>
                    <span>{{ $comments->count() }} reacties</span>
                </a>

                <x-site.embed.like-button
                    :model="$post"
                    route="posts.like"
                />

            </div>
        </footer>

        {{-- Comments --}}
        <section id="comments" class="pt-10 border-t border-neutral-200">
            <h2 class="text-xl font-semibold text-brand-900 mb-4">
                Reacties ({{ $comments->count() }})
            </h2>

            {{-- Add comment --}}
            <form action="{{ route('posts.comments.store', $post) }}" method="POST"
                  class="space-y-3 mb-8 rounded-2xl bg-white ring-1 ring-neutral-200 p-4">
                @csrf

                <div class="grid gap-3 sm:grid-cols-2">
                    <input type="text" name="author_name" placeholder="Naam (optioneel)"
                           class="w-full rounded-xl border-neutral-200 focus:border-brand-500 focus:ring-brand-500">
                    <input type="email" name="author_email" placeholder="E-mail (optioneel)"
                           class="w-full rounded-xl border-neutral-200 focus:border-brand-500 focus:ring-brand-500">
                </div>

                <textarea name="content" rows="4" required minlength="3"
                          placeholder="Schrijf een reactie..."
                          class="w-full rounded-xl border-neutral-200 focus:border-brand-500 focus:ring-brand-500"></textarea>

                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center rounded-xl bg-brand-900 px-4 py-2 text-sm font-medium text-bmlik-red
                                   ring-2 ring-brand-200 hover:bg-brand-800 transition">
                        Verstuur reactie
                    </button>
                </div>
            </form>

            {{-- Comment list --}}
            <div class="space-y-4">
                @forelse($comments as $comment)
                    <div class="rounded-2xl bg-white ring-1 ring-neutral-200 p-4">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-neutral-900">
                                {{ $comment->author_name ?? $comment->user?->name ?? 'Anoniem' }}
                            </p>
                            <time class="text-xs text-neutral-500 ml-12" datetime="{{ $comment->created_at->toIso8601String() }}">
                                {{ $comment->created_at->diffForHumans() }}
                            </time>

                            <x-site.embed.like-button
                                :model="$comment"
                                route="comments.like"
                            />



                        </div>

                        <p class="mt-2 text-sm text-neutral-700 whitespace-pre-line">
                            {{ $comment->content }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-neutral-600">Nog geen reacties.</p>
                @endforelse
            </div>

        </section>

    </div>
</x-site.layout>
