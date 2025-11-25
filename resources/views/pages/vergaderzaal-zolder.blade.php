<x-site.layout :title="'Vergaderzaal (Zolder)'" :section="'zaal-zolder'">
    <x-site.section-header
        title="Vergaderzaal op Zolder!"
        subtitle=" Knusse vergaderzaal onder het dak. Ideaal voor meetings, workshops en breakouts.
     "
        section="Te huur"
        align="center"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-12">
        {{-- Slider --}}
        <section aria-labelledby="media-banner">
            <h2 id="media-banner" class="sr-only">Foto’s van de Zolderzaal</h2>
            <div id="zaal-slider" class="splide" aria-label="Foto’s Zolderzaal">
                <div class="splide__track rounded-2xl shadow ring-1 ring-neutral-200">
                    <ul class="splide__list">
                        @forelse($photos as $src)
                            <li class="splide__slide">
                                <img src="{{ $src }}" alt="Zolderzaal" class="w-full h-64 sm:h-80 object-cover" loading="lazy">
                            </li>
                        @empty
                            <li class="splide__slide">
                                <div class="w-full h-64 sm:h-80 grid place-items-center text-neutral-500">Nog geen foto’s.</div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </section>

        {{-- Beschrijving --}}
        <section aria-labelledby="desc">
            <h2 id="desc" class="text-2xl font-semibold text-neutral-900">Over de Zolderzaal</h2>
            <div class="mt-3 text-neutral-700 space-y-3 leading-relaxed">
                <p><strong>Ligging:</strong> Zolderverdieping, rustig en afgezonderd.</p>
                <p><strong>Oppervlakte:</strong> ca. <em>65 m²</em> (placeholder).</p>
                <p><strong>Capaciteit:</strong> 10–16 personen afhankelijk van opstelling.</p>
                <p><strong>Faciliteiten:</strong> Presentatiescherm, whiteboard, koffie/thee, wifi.</p>
                <p class="text-sm text-neutral-500">* Placeholder-gegevens; vullen we later precies aan.</p>
            </div>
        </section>

        {{-- Google Calendar iFrame + modal trigger --}}
        <section aria-labelledby="calendar" class="space-y-6">
            <h2 id="calendar" class="text-2xl font-semibold text-neutral-900">Beschikbaarheid & Reservatie</h2>
            <p class="text-neutral-700">
                De kalender hieronder komt rechtstreeks uit Google Calendar. Gebruik de weergaveknoppen of spring naar een datum.
            </p>

            <div class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-sm font-medium text-neutral-700">Ga naar datum</label>
                    <input id="gcal-date" type="date" class="mt-1 rounded-xl border-neutral-300 focus:ring-2 focus:ring-neutral-800">
                </div>
                <div class="flex items-center gap-2">
                    <button data-mode="DAY"   class="px-3 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50">Dag</button>
                    <button data-mode="WEEK"  class="px-3 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50">Week</button>
                    <button data-mode="AGENDA"class="px-3 py-2 rounded-xl border border-neutral-300 hover:bg-neutral-50">Afspraken</button>
                </div>

                <div class="ml-auto">
                    <button type="button" id="openBooking"
                            class="inline-flex items-center justify-center rounded-2xl px-5 py-3 bg-neutral-900 text-white hover:bg-neutral-800">
                        Reserveer nu
                    </button>
                </div>
            </div>

            <div class="rounded-2xl overflow-hidden ring-1 ring-neutral-200 bg-white">
                <iframe id="gcal-iframe"
                        data-calendar-id="{{ config('google-calendar.calendar_id') }}"
                        src="https://calendar.google.com/calendar/embed?src={{ urlencode(config('google-calendar.calendar_id')) }}&ctz=Europe/Brussels&mode=WEEK&showTitle=0&showPrint=0&showTabs=1&showCalendars=0"
                        style="border:0" width="100%" height="800" frameborder="0" scrolling="no" loading="lazy"></iframe>
            </div>
        </section>

        {{-- Modal met hetzelfde Livewire-formulier --}}
        <dialog id="bookingDialog"
                class="rounded-2xl w-full max-w-xl p-0 shadow-2xl"
                x-data
                x-on:booking\:close.window="$el.close()"
                x-on:keydown.escape.window="$el.close()"
                x-on:clear-trix.window="
                    const input=document.getElementById('message-input'); if(input) input.value='';
                    const ed=document.querySelector('trix-editor[input='message-input']'); ed?.editor?.loadHTML('');
        ">
        <div class="bg-white rounded-2xl overflow-hidden">
            <div class="px-6 pt-6">
                <h3 class="text-xl font-semibold text-neutral-900">Reserveer de Zolderzaal</h3>
                <p class="text-neutral-600 mt-1 text-sm">We bevestigen per e-mail na controle.</p>
            </div>
            @livewire('reservation-public-form')
            <div class="px-6 pb-6 flex items-center justify-end">
                <button type="button" class="px-4 py-2 rounded-2xl border border-neutral-300 hover:bg-neutral-50"
                        x-on:click="$root.closest('dialog')?.close()">Sluiten</button>
            </div>
        </div>
        </dialog>

        {{-- CTA --}}
        <section class="text-center">
            <h2 class="text-2xl font-semibold text-neutral-900">Klaar om te boeken?</h2>
            <p class="mt-2 text-neutral-700">Zie je een vrij moment dat past? Klik en verstuur je aanvraag.</p>
            <button id="openBooking" type="button"
                    class="inline-flex mt-4 items-center justify-center rounded-2xl px-5 py-3 bg-neutral-900 text-white hover:bg-neutral-800">
                Start reservatie
            </button>
        </section>
    </div>

    {{-- Zelfde JS als grote zaal --}}
    @vite(['resources/js/pages/zaal.js'])
</x-site.layout>
