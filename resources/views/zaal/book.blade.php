<x-site.layout :title="'Grote Zaal Verhuur'" :section="'zaal'">
    <x-site.section-header
        title="Huur onze grote zaal!"
        subtitle="             Organiseer je evenement in het hart van Gent. Beschikbaar voor vergaderingen, cultuur, workshops en meer.

     "
        section="Te huur"
        align="center"
    />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-12">

        {{-- Media banner (slider) --}}
        <section aria-labelledby="media-banner">
            <h2 id="media-banner" class="sr-only">Foto’s van de Grote Zaal</h2>

            <div id="zaal-slider" class="splide" aria-label="Foto’s Grote Zaal">
                <div class="splide__track rounded-2xl shadow ring-1 ring-neutral-200">
                    <ul class="splide__list">
                        @forelse($photos as $src)
                            <li class="splide__slide">
                                <img src="{{ $src }}" alt="Grote Zaal" class="w-full h-64 sm:h-80 object-cover"
                                     loading="lazy">
                            </li>
                        @empty
                            <li class="splide__slide">
                                <div class="w-full h-64 sm:h-80 grid place-items-center text-neutral-500">
                                    Nog geen foto’s toegevoegd.
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </section>

        {{-- Beschrijving --}}
        <section aria-labelledby="desc">
            <h2 id="desc" class="text-2xl font-semibold text-neutral-900">Over de Grote Zaal</h2>
            <div class="mt-3 text-neutral-700 space-y-3 leading-relaxed">
                <p><strong>Ligging:</strong> Rustig gelegen in Gent (nabij openbaar vervoer, vlotte bereikbaarheid).</p>
                <p><strong>Oppervlakte:</strong> ca. <em>220 m²</em> (vul later exact in) — flexibel in te delen voor
                    recepties, lezingen, repetities of expo’s.</p>
                <p><strong>Capaciteit:</strong> tot <em>180 personen</em> staand of <em>120 zittend</em> (afhankelijk
                    van opstelling).</p>
                <p><strong>Faciliteiten:</strong> Basisgeluid, beamer, projectiescherm, wifi, sanitair, kitchenette.
                    Stoelen/tafels op aanvraag.</p>
                <p><strong>Toegang:</strong> Rolstoelvriendelijk, laad/los mogelijkheden aan ingang.</p>
                <p class="text-sm text-neutral-500">* Bovenstaande info is placeholder; we vullen dit later exact
                    aan.</p>
            </div>
        </section>

        {{-- Kalender + formulier trigger --}}
        <section aria-labelledby="calendar" class="space-y-6">
            <h2 id="calendar" class="text-2xl font-semibold text-neutral-900">Beschikbaarheid & Reservatie</h2>
            <p class="text-neutral-700">
                De kalender hieronder komt rechtstreeks uit Google Calendar. Gebruik de tabs (Dag/Week/Agenda) of onze
                snelle knoppen.
            </p>

            {{-- Toolbar --}}
            <div class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-sm font-medium text-neutral-700">Ga naar datum</label>
                    <input id="gcal-date" type="date"
                           class="mt-1 rounded-xl border-neutral-300 focus:ring-2 focus:ring-neutral-800">
                </div>

                <div class="flex items-center gap-2">
                    <button data-mode="DAY" class="px-3 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50">
                        Dag
                    </button>
                    <button data-mode="WEEK" class="px-3 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50">
                        Week
                    </button>
                    <button data-mode="AGENDA"
                            class="px-3 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50">Afspraken
                    </button>
                </div>

                <div class="ml-auto">
                    <button type="button" id="openBooking"
                            class="inline-flex items-center justify-center rounded-2xl px-5 py-3 bg-neutral-900 text-white hover:bg-neutral-800">
                        Reserveer nu
                    </button>
                </div>
            </div>

            {{-- Google Calendar iFrame --}}
            <div class="rounded-2xl overflow-hidden ring-1 ring-neutral-200 bg-white">
                <iframe
                    id="gcal-iframe"
                    data-calendar-id="{{ config('google-calendar.calendar_id') }}" {{-- RUWE ID, NIET urlencoden --}}
                    src="https://calendar.google.com/calendar/embed?src={{ urlencode(config('google-calendar.calendar_id')) }}&ctz=Europe/Brussels&mode=WEEK&showTitle=0&showPrint=0&showTabs=1&showCalendars=0"
                    style="border:0" width="100%" height="800" frameborder="0" scrolling="no" loading="lazy">
                </iframe>
            </div>
        </section>
        <section>
            {{-- Statusmeldingen --}}
            @if (session('status') === 'success')
                <div class="rounded-xl bg-green-50 text-green-800 p-3 ring-1 ring-green-200">
                    Bedankt! Je reservatieaanvraag is geregistreerd. We sturen een bevestiging via e-mail.
                </div>
            @elseif (session('status') === 'conflict')
                <div class="rounded-xl bg-amber-50 text-amber-800 p-3 ring-1 ring-amber-200">
                    Jammer, dit tijdslot is intussen bezet geraakt. Kies een ander moment.
                </div>
            @elseif (session('status') === 'validatie_fout')
                <div class="rounded-xl bg-rose-50 text-rose-800 p-3 ring-1 ring-rose-200">
                    Controleer de velden hieronder en probeer opnieuw.
                </div>
            @endif

            {{-- Modal Formulier --}}
            <dialog id="bookingDialog"
                    class="rounded-2xl w-full max-w-xl p-0 shadow-2xl"
                    x-data
                    x-on:reservation-saved.window="
            // sluit de modal
            $el.close();

            // Trix leegmaken
            const input = document.getElementById('message-input');
            if (input) input.value = '';
            const ed = document.querySelector('trix-editor[input=message-input]');
            try { ed?.editor?.loadHTML(''); } catch (_) {}
        "
                    x-on:keydown.escape.window="$el.close()"
            >
                <div class="bg-white rounded-2xl overflow-hidden">
                    <div class="px-6 pt-6">
                        <h3 class="text-xl font-semibold text-neutral-900">Reserveer de Grote Zaal</h3>
                        <p class="text-neutral-600 mt-1 text-sm">We bevestigen per e-mail na controle.</p>
                    </div>
                    @livewire('reservation-public-form')
                    <div class="px-6 pb-6 flex items-center justify-end">
                        <button type="button" data-close-dialog
                                class="px-4 py-2 rounded-2xl border border-neutral-300 hover:bg-neutral-50">
                            Sluiten
                        </button>
                    </div>
                </div>
            </dialog>
        </section>

        {{-- Call to Action --}}
        <section aria-labelledby="cta" class="text-center">
            <h2 id="cta" class="text-2xl font-semibold text-neutral-900">Klaar om te boeken?</h2>
            <p class="mt-2 text-neutral-700">Zie je een vrij moment dat past? Klik in de kalender en verstuur je
                aanvraag.</p>
            <a href="#calendar"
               class="inline-flex mt-4 items-center justify-center rounded-2xl px-5 py-3 bg-neutral-900 text-white hover:bg-neutral-800">
                Bekijk beschikbaarheid
            </a>
        </section>

        {{-- Uitleidende tekst --}}
        <section aria-labelledby="outro" class="text-center text-neutral-600">
            <h2 id="outro" class="sr-only">Praktisch</h2>
            <p>
                Heb je specifieke noden (catering, technische ondersteuning, extra materialen)?
                Laat het ons weten in het opmerkingenveld. We denken graag mee.
            </p>
        </section>
    </div>

    @vite(['resources/js/pages/zaal.js'])
    <script>
        // Luister op window voor het Livewire-browserevent
        window.addEventListener('booking:close', (e) => {
            const id = (e.detail && e.detail.id) ? e.detail.id : 'bookingDialog';
            const dlg = document.getElementById(id);

            if (dlg && typeof dlg.close === 'function') {
                dlg.close();
            }

            // Trix input en editor proper leegmaken
            const input = document.getElementById('message-input');
            if (input) input.value = '';

            // LET OP: attribuutselector mét quotes!
            const ed = document.querySelector('trix-editor[input="message-input"]');
            if (ed && ed.editor) {
                try { ed.editor.loadHTML(''); } catch (err) {}
            }
        });
    </script>
</x-site.layout>
