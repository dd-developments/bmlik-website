<x-site.layout :title="'Grote zaal huren'" :section="'te-huur'">
    <x-site.section-header
        title="Grote zaal huren"
        subtitle="Een warme, betaalbare ruimte voor vergaderingen, vormingen en groepsactiviteiten."
        section="Te huur"
        align="center"
    />

    @php($brand = '#9A2339')
    @php($brandLight = '#f7e9ec')

    @php($calendarUrl = route('zaal.grote'))             {{-- beschikbaarheid (kalenderpagina) --}}
    @php($bookUrl = route('zaal.book.form'))             {{-- boekingspagina (zaal/book.blade.php) --}}

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">

        {{-- HERO: foto + intro --}}
        <section class="grid gap-8 lg:grid-cols-2 lg:items-start">
            {{-- Foto --}}
            <div class="rounded-2xl overflow-hidden ring-1 ring-neutral-200 shadow-sm bg-neutral-100">
                <img
                    src="{{ asset('images/rent/grote-zaal/hero.jpg') }}"
                    alt="Grote zaal bij BMLIK"
                    class="w-full h-64 sm:h-80 object-cover"
                    loading="lazy"
                >
            </div>

            {{-- Intro + CTA --}}
            <div class="space-y-5">
                <p class="text-neutral-700 leading-7">
                    Bij BMLIK vzw kan je een warme, betaalbare ruimte huren voor vergaderingen,
                    vormingen, ontmoetingen en kleinere groepsactiviteiten.
                    Door hier te huren, steun je tegelijk het werk van BMLIK: een vereniging waar
                    mensen in armoede hun stem laten horen en samen strijden tegen uitsluiting.
                </p>

                <p class="text-neutral-700 leading-7">
                    De grote zaal (max. +/- 70 personen) is geschikt voor:
                </p>

                <ul class="list-disc pl-5 space-y-2 text-neutral-800">
                    <li>vergaderingen</li>
                    <li>vormingen, workshops en overlegmomenten</li>
                    <li>kleine infoavonden of themagesprekken</li>
                    <li>activiteiten van verenigingen, buurtgroepen of scholen</li>
                </ul>

                <p class="text-neutral-700 leading-7">
                    In de eerste plaats is de verhuur gericht op organisaties, groepen en initiatieven die
                    maatschappelijk willen bijdragen.
                </p>
            </div>
        </section>

        {{-- Grote centrale CTA --}}
        <section class="text-center">
            <div class="pt-6">
                <a href="{{ $bookUrl }}"
                   class="group relative w-full sm:w-auto inline-flex items-center justify-center gap-5
                      rounded-3xl px-10 py-7 sm:px-12 sm:py-8
                      text-bmlik-red font-bold shadow-lg transition
                      bg-gradient-to-r from-brand-900 via-brand-800 to-brand-900
                      ring-4 ring-brand-200 hover:ring-brand-300 hover:shadow-xl hover:scale-[1.03]">

                    {{-- groter icoon --}}
                    <svg class="w-10 h-10 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2"></rect>
                        <path d="M16 2v4M8 2v4M3 10h18" stroke-width="2" stroke-linecap="round"></path>
                    </svg>

                    <span class="text-2xl sm:text-3xl leading-tight">
                        Bekijk beschikbaarheid &amp; reservatie
                    </span>
                </a>

                <p class="text-sm text-neutral-600 mt-4">
                    Klik hier om de kalender te bekijken en je aanvraag te starten.
                </p>
            </div>
        </section>


        {{-- INFO-BLOKKEN --}}
        <section class="grid gap-8 lg:grid-cols-2">
            {{-- Praktisch --}}
            <div class="rounded-2xl border border-neutral-200 bg-[#f7e9ec] p-6 shadow-sm space-y-3">
                <h2 class="text-lg font-semibold text-brand-900">Praktisch</h2>
                <ul class="list-disc pl-5 space-y-2 text-neutral-800">
                    <li>tafels en stoelen aanwezig (flexibel op te stellen)</li>
                    <li>basispresentatiemateriaal: scherm / beamer / flip-over / whiteboard</li>
                    <li>koffie- en theefaciliteiten inbegrepen</li>
                    <li>toegang tot keukentje</li>
                    <li>WIFI</li>
                </ul>
            </div>

            {{-- Tarieven --}}
            <div class="rounded-2xl border border-neutral-200 bg-[#f7e9ec] p-6 shadow-sm space-y-3">
                <h2 class="text-lg font-semibold text-brand-900">Tarieven</h2>
                <p class="text-neutral-700 leading-7">
                    De zaal wordt betaalbaar én eerlijk aangeboden en wordt verhuurd per dagdeel.
                </p>
                <ul class="list-disc pl-5 space-y-2 text-neutral-800 font-medium">
                    <li>voormiddag: 60€</li>
                    <li>namiddag: 60€</li>
                    <li>avond: 60€</li>
                </ul>
            </div>

            {{-- Toegankelijkheid (col-span-2) --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm space-y-3 lg:col-span-2">
                <h2 class="text-lg font-semibold text-brand-900">Toegankelijkheid</h2>
                <ul class="list-disc pl-5 space-y-2 text-neutral-800">
                    <li>De grote zaal ligt op het gelijkvloers en is rolstoeltoegankelijk.</li>
                    <li>Het sanitair is rolstoeltoegankelijk.</li>
                </ul>
            </div>

            {{-- Bereikbaarheid (col-span-2) --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm space-y-4 lg:col-span-2">
                <h2 class="text-lg font-semibold text-brand-900">Bereikbaarheid</h2>

                <div class="space-y-2">
                    <h3 class="font-semibold text-neutral-900">Met het openbaar vervoer</h3>
                    <p class="text-neutral-700 leading-7">
                        BMLIK ligt vlak bij Gent Zuid en is goed bereikbaar met bus en tram.
                    </p>

                    <div class="text-neutral-800">
                        <div class="font-medium mt-2">Dichtstbijzijnde haltes</div>
                        <ul class="list-disc pl-5 space-y-2 mt-2">
                            <li>
                                Bus – halte Gent Tweebruggenstraat (± 1 minuut wandelen)<br>
                                Lijnen: 33, 55, 70, 76, 77, 78
                            </li>
                            <li>
                                Tram & bus – omgeving Gent Lippensplein / Gent Zuid (± 8–10 min wandelen)
                                <ul class="list-[circle] pl-5 mt-1 space-y-1">
                                    <li>Tram: lijnen T1 en T3</li>
                                    <li>Bus: o.a. lijnen 55, 5A, 70, 71, 76, 78</li>
                                </ul>
                            </li>
                        </ul>
                    </div>

                    <p class="text-neutral-700 leading-7 mt-2">
                        Vanaf de stations Gent-Sint-Pieters en Gent-Dampoort zijn er vlotte bus- en tramverbindingen
                        naar Gent Zuid / Lippensplein.
                    </p>
                </div>

                <div class="space-y-2 pt-1">
                    <h3 class="font-semibold text-neutral-900">Met de fiets</h3>
                    <ul class="list-disc pl-5 space-y-1 text-neutral-800">
                        <li>BMLIK ligt op fietsafstand van centrum Gent en Gent Zuid.</li>
                        <li>Er is geen eigen fietsstalling aan het gebouw.</li>
                        <li>Je kan je fiets wel vastmaken aan de voorgevel van het gebouw.</li>
                    </ul>
                </div>

                <div class="space-y-2 pt-1">
                    <h3 class="font-semibold text-neutral-900">Met de auto</h3>
                    <p class="text-neutral-700 leading-7">
                        In de Nieuwebosstraat zijn geen parkeerplaatsen. Er zijn betalende parkeermogelijkheden in de buurt.
                    </p>

                    <div class="text-neutral-800">
                        <div class="font-medium mt-2">Ondergrondse parking</div>
                        <ul class="list-disc pl-5 space-y-1 mt-1">
                            <li>Interparking Gent Zuid (P3 Gent Zuid) – onder het Gent-Zuidcomplex.</li>
                        </ul>

                        <div class="font-medium mt-3">Betalend parkeren op straat (omgeving)</div>
                        <ul class="list-disc pl-5 space-y-1 mt-1">
                            <li>Kasteellaan</li>
                            <li>Visserij</li>
                            <li>Ferdinand Lousbergskaai</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA onderaan--}}
        <section class="text-center pt-4">
            <a href="{{ $bookUrl }}"
               class="inline-flex items-center justify-center rounded-2xl px-9 py-4 sm:px-12 sm:py-5
                      bg-brand-900 text-bmlik-red hover:bg-brand-800 transition
                      font-semibold text-base sm:text-lg shadow-md hover:shadow-lg">
                Grote zaal reserveren
            </a>
        </section>

    </div>
</x-site.layout>
