 <x-site.layout :title="'Programma'" :section="'werking'">
        <x-site.section-header section="Werking" title="Programma" />

        @php($brand = '#9A2339')

        <section class="max-w-6xl mx-auto px-4 mt-10 sm:px-6 lg:px-8 py-10 space-y-8">
            {{-- Kalender embed --}}
            <x-ui.calendar-embed
                :brand="$brand"
                :height="720"
                :legend="[
                ['label' => 'Bijeenkomsten',       'color' => '#9A2339'],
                ['label' => '17 oktober-werking',   'color' => '#D97706'],
                ['label' => 'Onderwijs',            'color' => '#2563EB'],
                ['label' => 'Cultuur',              'color' => '#16A34A'],
            ]"
            />

            {{-- (Optioneel) Snelle info / CTA’s onder de kalender --}}
            <div class="grid md:grid-cols-3 gap-6">
                <div class="rounded-2xl ring-1 ring-neutral-200 bg-white p-5">
                    <h3 class="text-base font-semibold mb-2" style="color: {{ $brand }}">Tijdzone</h3>
                    <p class="text-sm text-neutral-800">Alle tijden worden getoond in <strong>Europe/Brussels</strong>.</p>
                </div>

                <div class="rounded-2xl ring-1 ring-neutral-200 bg-white p-5">
                    <h3 class="text-base font-semibold mb-2" style="color: {{ $brand }}">Toevoegen aan je agenda</h3>
                    <p class="text-sm text-neutral-800">
                        Gebruik de knop “+ Google Agenda” in de embed, of vraag een <em>read-only</em> iCal-link aan.
                    </p>
                </div>

                <div class="rounded-2xl ring-1 ring-neutral-200 bg-white p-5">
                    <h3 class="text-base font-semibold mb-2" style="color: {{ $brand }}">Vrijwilligers</h3>
                    <p class="text-sm text-neutral-800">
                        Zin om te helpen bij logistiek of organisatie?
                    </p>
                    <div class="mt-3">
                        <a href="{{ url('/vrijwilligers') }}"
                           class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-white transition hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2"
                           style="background: {{ $brand }};">
                            Meld je aan
                        </a>
                    </div>
                </div>
            </div>

            {{-- (Optioneel) Lijst “Komende activiteiten” – vul $events in via controller als je wil, zoals bij Grote Zaal --}}
            @isset($events)
                <section>
                    <h3 class="text-lg font-semibold mb-4" style="color: {{ $brand }}">Komende activiteiten</h3>
                    <div class="divide-y divide-neutral-200 rounded-2xl ring-1 ring-neutral-200 bg-white">
                        @forelse($events as $e)
                            <article class="p-4 sm:p-5 hover:bg-neutral-50 transition">
                                <h4 class="font-medium">{{ $e['title'] }}</h4>
                                <p class="text-sm text-neutral-700 mt-1">
                                    {{ \Illuminate\Support\Str::of($e['start'])->whenFilled(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('ddd D MMM YYYY HH:mm')) }}
                                    @if(!empty($e['end']))
                                        – {{ \Carbon\Carbon::parse($e['end'])->translatedFormat('HH:mm') }}
                                    @endif
                                    @if(!empty($e['location'])) • {{ $e['location'] }} @endif
                                </p>
                                @if(!empty($e['desc']))
                                    <p class="text-sm text-neutral-700 mt-2">{{ $e['desc'] }}</p>
                                @endif
                            </article>
                        @empty
                            <p class="p-5 text-sm text-neutral-600">Momenteel geen items.</p>
                        @endforelse
                    </div>
                </section>
            @endisset
        </section>
</x-site.layout>
