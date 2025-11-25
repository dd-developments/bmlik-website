@php
    $nieuwsbrieven = [
        [
            'titel' => 'Mei – Juni 2025',
            'bestand' => asset('files/nieuwsbrieven/2025_mei_juni.pdf'),
            'image' => asset('images/nieuwsbrieven/mei_juni_2025.jpg'),
        ],
        [
            'titel' => 'Juli – Augustus 2025',
            'bestand' => asset('files/nieuwsbrieven/2025_juli_augustus.pdf'),
            'image' => asset('images/nieuwsbrieven/juli_augustus_2025.jpg'),
        ],
        [
            'titel' => 'September – Oktober 2025',
            'bestand' => asset('files/nieuwsbrieven/2025_sept_okt.pdf'),
            'image' => asset('images/nieuwsbrieven/sept_okt_2025.png'),
        ],
    ];
@endphp
<x-site.layout :title="'Nieuwsbrieven'" :section="'nieuwsbrieven'">
    <x-site.section-header
        title="Nieuwsbrieven BMLIK!"
        subtitle="Op deze pagina kan je onze tweemaandelijkse nieuwsbrieven terugvinden.
            Zo blijf je op de hoogte van onze activiteiten, verhalen en wat leeft binnen BMLIK.
     "
        section="Nieuwsbrieven"
        align="center"
    />


    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">


            @foreach($nieuwsbrieven as $nb)
                <article class="group rounded-2xl overflow-hidden bg-white shadow-sm ring-1 ring-neutral-200 transition hover:shadow-md hover:ring-[#9A2339]/40">
                    <a href="{{ $nb['bestand'] }}" target="_blank" rel="noopener" class="block">
                        <figure class="relative overflow-hidden aspect-[4/3]">
                            <img
                                src="{{ $nb['image'] }}"
                                alt="{{ $nb['titel'] }}"
                                class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105"
                                width="400" height="300" loading="lazy"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                            <div class="absolute bottom-3 left-3 text-white font-semibold drop-shadow-lg">
                                <span>{{ $nb['titel'] }}</span>
                            </div>
                        </figure>
                    </a>
                    <div class="p-5 flex items-center justify-between">
                        <p class="text-sm text-neutral-600">Klik om te lezen</p>
                        <a href="{{ $nb['bestand'] }}" target="_blank"
                           class="inline-flex items-center gap-2 text-[#9A2339] hover:text-[#7d1c2f] font-medium transition">
                            <x-heroicon-o-document-text class="w-5 h-5" /> PDF
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pb-16">
        <div class="mt-16 text-center">
            <p class="text-neutral-700">
                Wil je automatisch onze nieuwsbrief ontvangen?
            </p>
            <a href="{{ route('contact') }}"
               class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#9A2339] px-5 py-2 text-white font-medium hover:opacity-90 transition">
                <x-heroicon-o-envelope class="w-5 h-5" />
                Neem contact op
            </a>
        </div>
    </section>
</x-site.layout>
