@props([
    // Public Google Calendar embed URL (of andere embed) – zet dit in .env als CALENDAR_EMBED_URL
    'src' => config('services.calendar.embed_url', env('CALENDAR_EMBED_URL')),
    // Hoogte in px voor desktop; mobile krijgt automatisch 5:6 verhouding
    'height' => 720,
    // Brandkleur
    'brand'  => '#9A2339',
    // Optionele titel/legend
    'title'  => 'Programma',
    'legend' => null,
])

<section class="rounded-2xl ring-1 ring-neutral-200 bg-white overflow-hidden">
    {{-- Header / legend --}}
    <div class="px-5 py-4 flex items-center justify-between"
         style="background: {{ $brand }};">
        <h2 class="text-white font-semibold tracking-tight">
            {{ $title }}
        </h2>

        @if($legend)
            <div class="hidden sm:flex items-center gap-4 text-white/90 text-sm">
                {{-- voorbeeld legend items --}}
                @foreach($legend as $item)
                    <span class="inline-flex items-center gap-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full"
                              style="background: {{ $item['color'] ?? 'white' }};"></span>
                        {{ $item['label'] ?? '' }}
                    </span>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Responsive iframe wrapper --}}
    <div class="w-full">
        <div class="block sm:hidden aspect-[5/6] bg-neutral-50">
            <iframe
                src="{{ $src }}"
                title="Google Calendar"
                class="w-full h-full"
                loading="lazy"
                frameborder="0"
                allow="clipboard-write"
            ></iframe>
        </div>

        <div class="hidden sm:block" style="height: {{ (int) $height }}px;">
            <iframe
                src="{{ $src }}"
                title="Google Calendar"
                class="w-full h-full"
                loading="lazy"
                frameborder="0"
                allow="clipboard-write"
            ></iframe>
        </div>
    </div>
</section>
