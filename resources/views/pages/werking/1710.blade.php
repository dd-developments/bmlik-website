<x-site.layout :title="'Werkgroep 17 Oktober'" :section="'werking'">
    <x-site.section-header
        section="Werking"
        title="Werkgroep 17 Oktober" />

    @php
        $brand = '#9A2339';

            // Reusable effects
            $imgFx = implode(' ', [
                'transition duration-200 ease-out motion-reduce:transition-none',
                'will-change-transform',
                'hover:shadow-md hover:ring-[#9A2339]',
                'motion-safe:hover:scale-[1.01]',
                'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#9A2339]',
            ]);

            $cardFx = 'transition duration-200 ease-out motion-reduce:transition-none hover:shadow-md';

            $bannerFx = implode(' ', [
                'transition duration-200 ease-out motion-reduce:transition-none',
                'hover:-translate-y-0.5',
                'focus-visible:outline-none focus-visible:ring-2',
            ]);
    @endphp

    <section class="max-w-6xl mx-auto mt-10 px-4 sm:px-6 lg:px-8 py-10">
        {{-- HERO --}}
        <figure class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-neutral-50 {{ $imgFx }}">

            <img src="{{ asset('images/werking/17_10_2025.png') }}"
                alt="Herdenking Werelddag van verzet tegen extreme armoede op het Sint-Pietersplein"
                class="w-full h-[320px] sm:h-[420px] object-cover"
                loading="lazy">
        </figure>

        {{-- INTRO + CALLS --}}
        <div class="mt-8 grid md:grid-cols-[60%_40%] gap-8">
            {{-- LINKERKOLOM (tekst) --}}
            <div class="space-y-6">
                <h2 class="text-2xl font-semibold" style="color: {{ $brand }}">Werelddag van verzet tegen extreme armoede</h2>

                <p class="text-neutral-800">
                    17&nbsp;oktober is de <strong>Werelddag van verzet tegen extreme armoede</strong>.
                    Dit is een internationale dag van verzet waarop we vragen om samen met ons verontwaardigd te zijn
                    over het feit dat er nog steeds 1 op 7 Belgen in armoede leeft.
                </p>

                <p class="text-neutral-800">
                    Deze dag wordt in Gent samen vormgegeven met verschillende armoedeorganisaties.
                    Tijdens de jaarlijkse herdenking houden we een <strong>minuut stilte</strong> voor alle slachtoffers van armoede en uitsluiting
                    en roepen we op tot <strong>engagement</strong>. De herdenking vindt plaats om <strong>19:00</strong> op het
                    <strong>Sint-Pietersplein</strong>, waar zich een gedenksteen bevindt.
                </p>

                <div class="rounded-xl px-4 py-3 text-white text-sm sm:text-base {{ $bannerFx }}"
                     style="background: {{ $brand }};">
                    <strong>Wij zoeken</strong> vrijwilligers die willen meedenken over de actie én
                    helpende handen voor de logistiek (op- en afbouw, vervoer van materiaal, …).
                </div>

                {{-- Praktische info kaart --}}
                <div class="rounded-2xl ring-1 ring-neutral-200 bg-white p-5 {{ $cardFx }}">
                    <h3 class="text-base font-semibold mb-3" style="color: {{ $brand }}">Praktisch</h3>
                    <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm text-neutral-800">
                        <div>
                            <dt class="font-medium">Wanneer</dt>
                            <dd>Elk jaar op 17 oktober — aanvang 19:00</dd>
                        </div>
                        <div>
                            <dt class="font-medium">Waar</dt>
                            <dd>Sint-Pietersplein, Gent (aan de gedenksteen)</dd>
                        </div>
                        <div>
                            <dt class="font-medium">Met wie</dt>
                            <dd>In samenwerking met Gentse armoedeorganisaties</dd>
                        </div>
                        <div>
                            <dt class="font-medium">Meedoen</dt>
                            <dd>Word vrijwilliger of denk mee aan de actie</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ url('/contact') }}"
                           class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-white {{ $bannerFx }}"
                           style="background: {{ $brand }};">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v.4l-10 5-10-5V6Z"/><path d="M2 8.2v9.8A2 2 0 0 0 4 20h16a2 2 0 0 0 2-2V8.2l-9.4 4.7a2 2 0 0 1-1.8 0L2 8.2Z"/></svg>
                            Contact / Meedenken
                        </a>
                        <a href="{{ url('/vrijwilligers') }}"
                           class="inline-flex items-center gap-2 rounded-lg px-4 py-2 ring-1 ring-neutral-300 text-neutral-900 hover:ring-neutral-400 transition">
                            Vrijwilliger worden
                        </a>
                    </div>
                </div>
            </div>

            {{-- RECHTERKOLOM (beeld + quote) --}}
            <aside class="space-y-6">
                <figure class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-neutral-50 {{ $imgFx }}"
                        style="aspect-ratio: 3 / 3;">
                    <img
                        src="{{ asset('images/werking/1710.jpg') }}"
                         alt="Samenkomst en herdenking op Werelddag 17 oktober"
                         class="w-full h-full object-cover"
                         loading="lazy">
                </figure>

                <blockquote class="rounded-2xl ring-1 ring-neutral-200 bg-white p-5 italic text-neutral-800 {{ $cardFx }}">
                    “Ons signaal naar het beleid is sterker wanneer het vertrekt vanuit eigen beleving.”
                </blockquote>
            </aside>
        </div>
    </section>
</x-site.layout>
