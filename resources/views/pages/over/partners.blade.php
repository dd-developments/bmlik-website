{{-- Over ons – Partners --}}
<x-site.layout :title="'Partners'" :section="'over'">
    <x-site.section-header section="Over ons" title="Partners" />

    @php($brand = '#9A2339')
    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        {{-- Intro --}}
        <p class="text-center text-neutral-700 max-w-3xl mx-auto leading-relaxed">
            De Beweging van Mensen met Laag Inkomen en Kinderen werkt samen met een aantal waardevolle partners
            die dezelfde visie delen in de strijd tegen armoede en uitsluiting.
        </p>

        {{-- Partnergrid --}}
        @php
            $partners = [
                [
                    'naam' => 'Gents Collectief Tegen Armoede',
                    'logo' => 'gentscollectief.png',
                    'url' => 'https://gentscollectieftegenarmoede.be/',
                ],
                [
                    'naam' => 'De Zuidpoort',
                    'logo' => 'zuidpoort.png',
                    'url' => 'http://www.dezuidpoortgent.be/',
                ],
                [
                    'naam' => 'SIVI vzw',
                    'logo' => 'sivi.jpg',
                    'url' => 'http://www.vzwsivi.be/',
                ],
                [
                    'naam' => 'Jong Gent In Actie (JGIA)',
                    'logo' => 'jgia.png',
                    'url' => 'https://www.jgia.be/',
                ],
                [
                    'naam' => 'Netwerk tegen Armoede',
                    'logo' => 'netwerk.png',
                    'url' => 'http://www.netwerktegenarmoede.be/',
                ],
                [
                    'naam' => 'ATD Vierde Wereld',
                    'logo' => 'atd.png',
                    'url' => 'http://www.atd-vierdewereld.be/',
                ],
                [
                    'naam' => 'Uit De Marge',
                    'logo' => 'uitdemarge.png',
                    'url' => 'https://www.uitdemarge.be/',
                ],
            ];
        @endphp

        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 place-items-center">
            @foreach ($partners as $partner)
                <a href="{{ $partner['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="group flex flex-col items-center justify-center text-center p-6 bg-white rounded-2xl shadow-sm ring-1 ring-neutral-200 hover:shadow-md hover:ring-[#9A2339]/30 transition duration-300 ease-in-out w-full max-w-[220px]">
                    <img
                        src="{{ asset('images/partners/' . $partner['logo']) }}"
                        alt="{{ $partner['naam'] }}"
                        class="h-24 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                        width="200" height="200" loading="lazy"
                    >
                    <p class="mt-4 text-sm font-medium text-neutral-700 group-hover:text-[#9A2339] transition">
                        {{ $partner['naam'] }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>
</x-site.layout>
