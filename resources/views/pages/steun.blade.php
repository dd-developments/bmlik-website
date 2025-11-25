<x-site.layout :title="'Steun Ons'" :section="'steun'">
    <x-site.section-header
        title="Steun ons & onze werking!"
        subtitle=" Help ons de strijd tegen armoede voort te zetten. Ontdek hoe jouw steun en subsidies
            het verschil maken voor gezinnen in kwetsbare situaties.
     "
        section="Steun ons"
        align="center"
    />

    <section class="mx-auto max-w-5xl mt-10 px-4 sm:px-6 lg:px-8">

        {{-- STEUNONS-INTRO --}}
        <div class="flex flex-col items-center text-center space-y-8">
            <div class="overflow-hidden rounded-2xl shadow-md ring-1 ring-neutral-200 w-full max-w-2xl">
                <img src="{{ asset('images/steunons.png') }}" alt="Steun BMLIK"
                     class="object-cover w-full h-auto" loading="lazy">
            </div>
            <div class="space-y-6 max-w-3xl">
                <h2 class="text-2xl font-semibold text-[#9A2339]">Waarom jouw steun telt</h2>
                <p class="text-neutral-700 leading-relaxed">
                    De Beweging van Mensen met Laag Inkomen en Kinderen zet zich dagelijks in
                    om armoede bespreekbaar te maken en concrete oplossingen te realiseren.
                    Jouw bijdrage — groot of klein — helpt ons gezinnen te versterken,
                    activiteiten te organiseren en mensenrechten te verdedigen.
                </p>
                <p class="text-neutral-700 leading-relaxed">
                    Door te steunen draag je bij aan structurele verandering en aan hoop
                    voor wie het moeilijk heeft. Elke vorm van steun wordt met dankbaarheid
                    ontvangen.
                </p>

                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 text-white bg-[#9A2339] px-6 py-3 rounded-lg font-medium shadow hover:bg-[#811c2f] transition">
                    <x-heroicon-o-heart class="w-5 h-5" />
                    Neem contact op om te steunen
                </a>
            </div>



            {{-- DONATIEBANNER --}}
            @include('components.site.embed.donatiebanner')
        </div>

        {{-- SUBSIDIES --}}
        <div class="border-t border-neutral-200 pt-12">
            <h2 class="text-2xl font-semibold text-[#9A2339] text-center mb-10">
                Onze structurele steun & subsidies
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 justify-items-center">
                @php
                    $partners = [
                        ['img' => 'images/subsidies/gent.jpeg', 'alt' => 'Stad Gent'],
                        ['img' => 'images/subsidies/pov.png', 'alt' => 'Provincie Oost-Vlaanderen'],
                        ['img' => 'images/subsidies/vlaamseoverheid.jpg', 'alt' => 'Vlaamse Overheid'],
                        ['img' => 'images/subsidies/ocmwgent.png', 'alt' => 'OCMW Gent'],
                    ];
                @endphp

                @foreach($partners as $p)
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-6 ring-1 ring-neutral-100 flex flex-col items-center justify-center w-full max-w-[220px]">
                        <img src="{{ asset($p['img']) }}" alt="{{ $p['alt'] }}"
                             class="object-contain h-24 w-auto mb-4">
                        <p class="text-sm text-neutral-700 text-center font-medium">{{ $p['alt'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-site.layout>
