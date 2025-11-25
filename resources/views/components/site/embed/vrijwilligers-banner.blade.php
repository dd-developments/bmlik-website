@props([
  'route' => route('vrijwilligerswerk'),
  'img'   => asset('images/volunteers/hero.jpg'),
])

<article class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-white">
    {{-- Hero figure --}}
    <figure class="overflow-hidden bg-neutral-50">
        <img src="{{ $img }}" alt="Vrijwilligers bij BMLIK"
             class="w-full h-48 sm:h-56 md:h-64 object-cover" width="910" height="584" loading="lazy">
    </figure>

    {{-- Body --}}
    <div class="p-6">
        <h3 class="text-xl font-semibold text-neutral-900">Word vrijwilliger</h3>
        <p class="mt-2 text-neutral-700">
            Help mee op activiteiten, themagroepen of administratie. Je tijd maakt een echt verschil.
        </p>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <a href="{{ $route }}"
               class="inline-flex items-center rounded-lg bg-[#9A2339] px-3.5 py-2 text-sm font-medium text-white hover:opacity-95">
                Meld je aan →
            </a>
            <a href="{{ $route }}#faq"
               class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm text-neutral-800 hover:bg-neutral-50">
                Veelgestelde vragen
            </a>
        </div>
    </div>
</article>
