<x-site.layout :title="'Themawerking!'" :section="'werking'">
    <x-site.section-header section="Werking" title="Themawerking!" />

    @php
        $brand = '#9A2339';
            // Eén plek om de hover/focus-styling te beheren
            $imgFx = implode(' ', [
                'transition duration-200 ease-out motion-reduce:transition-none',
                'will-change-transform',
                'hover:shadow-md hover:ring-[#9A2339]',
                'motion-safe:hover:scale-[1.01]',
                'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#9A2339]',
            ]);

            $bannerFx = implode(' ', [
                'transition duration-200 ease-out motion-reduce:transition-none',
                'hover:-translate-y-0.5',
                'focus-visible:outline-none focus-visible:ring-2',
            ]);
    @endphp

    <section class="max-w-6xl mx-auto px-4 mt-10 sm:px-6 lg:px-8 py-10">
        <div class="grid md:grid-cols-[40%_60%] gap-x-10">

            {{-- ================= LINKERKOLOM ================= --}}
            <div class="space-y-10">
                {{-- 1. Bijeenkomsten --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Bijeenkomsten</h2>
                    <p>Elke derde donderdag van de maand organiseren we in het Huis van de Mensenrechten
                        een bijeenkomst met gezinnen in armoede. We werken met de dialoogmethode: mensen in armoede nemen zelf het woord en brengen thema’s aan die uit hun eigen ervaringen groeien.</p>
                    <p>Daarnaast maakt het de mensen in armoede weerbaarder en vergroot het hun zelfvertrouwen.</p>

                    <div class="rounded-xl px-4 py-3 text-white text-sm sm:text-base {{ $bannerFx }}"
                         style="background:{{ $brand }};">
                        <strong>Gezocht</strong> chauffeurs (heen 17:30 – terug 20:00, elke 3e donderdag) en babysitters.
                    </div>
                </section>

                {{-- 2. Werkgroep 17 Oktober --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Werkgroep 17 Oktober</h2>
                    <p>17 oktober is de Werelddag van verzet tegen extreme armoede. In Gent herdenken we om 19u op het Sint-Pietersplein slachtoffers van armoede en uitsluiting, en roepen we op tot engagement.</p>

                    <div class="rounded-xl px-4 py-3 text-white text-sm sm:text-base {{ $bannerFx }}"
                         style="background:{{ $brand }};">
                        <strong>Wij zoeken</strong> meedenkers én helpende handen (logistiek, opbouw, vervoer, materiaal).
                    </div>
                </section>

                {{-- FOTO LINKS — NA 2E BLOK (kleine nudge naar beneden) --}}
                <figure class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-neutral-50 my-6 {{ $imgFx }}"
                        style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset('images/werking/thema1.jpg') }}"
                         alt="Bijeenkomsten"
                         class="w-full h-full object-cover"
                         loading="lazy">
                </figure>

                {{-- 3. Werkgroep Onderwijs --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Werkgroep Onderwijs</h2>
                    <p>In samenwerking met De Zuidpoort vzw bundelen we ervaringen van ouders rond onderwijs en signaleren we knelpunten (o.a. digitale communicatiekloof) aan scholen en beleid.</p>

                    <div class="rounded-xl px-4 py-3 text-white text-sm sm:text-base {{ $bannerFx }}"
                         style="background:{{ $brand }};">
                        <strong>Wij zoeken</strong> actieve leden én speurders naar nieuwe gezinnen.
                    </div>
                </section>

                {{-- 4. Werkgroep Redactie --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Werkgroep Redactie</h2>
                    <p>We schrijven artikels, interviews en verslagen voor ons tweemaandelijks tijdschrift en bespreken de thema’s tijdens de redactieraad.</p>

                    <div class="rounded-xl px-4 py-3 text-white text-sm sm:text-base {{ $bannerFx }}"
                         style="background:{{ $brand }};">
                        <strong>Wij zoeken</strong> schrijvers/redactiemakers.
                    </div>
                </section>

                {{-- 5. Werkgroep Cultuur --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Werkgroep Cultuur</h2>
                    <p>We verlagen drempels naar cultuur, stimuleren UiTPAS-gebruik en organiseren maandelijks activiteiten zoals het Sinterklaasfeest of de nieuwjaarsreceptie.</p>

                    <div class="rounded-xl px-4 py-3 text-white text-sm sm:text-base {{ $bannerFx }}"
                         style="background:{{ $brand }};">
                        <strong>Wij zoeken</strong> mee-organisatoren & UiTPAS-helpers; iemand die het UiTPAS-aanbod opvolgt.
                    </div>
                </section>

                {{-- 6. Waardige Uitvaart --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Werkgroep Waardige Uitvaart</h2>
                    <p>De werkgroep boekte mooie resultaten. Vrijwilligers werken nu mee met het Contactpunt Waardige Uitvaart om waardig afscheid mogelijk te maken voor iedereen.</p>
                </section>

                {{-- 7. Vrijwilligersavonden --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Vrijwilligersavonden</h2>
                    <p>Elke twee maanden een avond met vorming rond armoede, ervaringsuitwisseling en betrokkenheid bij de organisatie.</p>
                </section>

                {{-- 8. Denkdagen --}}
                <section class="space-y-3">
                    <h2 class="text-xl font-semibold" style="color:{{ $brand }}">Denkdagen</h2>
                    <p>Jaarlijkse denkdag voor vrijwilligers en Raad van Bestuur rond een intern organisatie-thema.</p>
                </section>
            </div>

            {{-- ================= RECHTERKOLOM ================= --}}
            @php
                $rightImages = [
                    ['src' => 'images/werking/thema2.jpg',  'alt' => 'Werkgroep 17 Oktober'],
                    ['src' => 'images/werking/thema3.jpg',  'alt' => 'Werkgroep Onderwijs'],
                    ['src' => 'images/werking/thema4.jpeg', 'alt' => 'Werkgroep Redactie'],  // .jpeg
                    ['src' => 'images/werking/thema5.jpg',  'alt' => 'Werkgroep Cultuur'],
                ];
            @endphp

            <div class="hidden md:grid grid-rows-4 gap-6 pl-0 md:pl-6">
                @foreach($rightImages as $img)
                    <figure class="overflow-hidden rounded-2xl ring-1 ring-neutral-200 bg-neutral-50 {{ $imgFx }}"
                            style="aspect-ratio: 4 / 3;">
                        <img src="{{ asset($img['src']) }}"
                             alt="{{ $img['alt'] }}"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </figure>
                @endforeach
            </div>
        </div>

        {{-- ================= MOBIEL ================= --}}
        <div class="md:hidden mt-8 grid grid-cols-2 gap-4">
            @foreach ([
                'images/werking/thema1.jpg',
                'images/werking/thema2.jpg',
                'images/werking/thema3.jpg',
                'images/werking/thema4.jpeg',
                'images/werking/thema5.jpg',
            ] as $src)
                <figure class="overflow-hidden rounded-xl ring-1 ring-neutral-200 bg-neutral-50 {{ $imgFx }}"
                        style="aspect-ratio: 4 / 3;">
                    <img src="{{ asset($src) }}" class="w-full h-full object-cover" loading="lazy" alt="">
                </figure>
            @endforeach
        </div>
    </section>
</x-site.layout>
