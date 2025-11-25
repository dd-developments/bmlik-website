<x-site.layout :title="'Kantoren – 2e Verdieping'" :section="'kantoren-v2'">
    <x-site.section-header
        title="Kantoren – 2e Verdieping"
        subtitle="4 ruime units met eigen sanitair & keuken – €900/maand"
        section="Te huur"
        align="center"
    />

    <div class="max-w-7xl mt-10 mx-auto px-4 sm:px-6 py-10 space-y-12">
        {{-- Slider --}}
        <section>
            <div id="zaal-slider" class="splide" aria-label="Kantoren verdieping 1">
                <div class="splide__track rounded-2xl shadow ring-1 ring-neutral-200">
                    <ul class="splide__list">
                        @foreach($photos as $src)
                            <li class="splide__slide">
                                <img src="{{ $src }}" alt="Kantoor V1" class="w-full h-64 sm:h-80 object-cover" loading="lazy">
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- Korte specs --}}
        <section>
            <h2 class="text-2xl font-semibold text-neutral-900">Specificaties</h2>
            <ul class="mt-3 grid sm:grid-cols-2 gap-2 text-neutral-700">
                <li>4 aparte kantoorruimtes</li>
                <li>Eigen sanitair en keuken</li>
                <li>Toegang 24/7</li>
                <li>Snelle wifi</li>
                <li>Nabij OV & centrum</li>
                <li>Huur: <strong>€900/maand</strong> (excl. verbruik)</li>
            </ul>
        </section>

        {{-- Extra galerij (bladvulling) --}}
        <section>
            <h2 class="text-2xl font-semibold text-neutral-900">Impressie</h2>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                @foreach($gallery as $g)
                    <img src="{{ $g }}" class="w-full h-32 object-cover rounded-xl ring-1 ring-neutral-200" alt="">
                @endforeach
            </div>
        </section>

        {{-- CTA --}}
        <section class="text-center">
            <p class="text-neutral-700">Interesse of bezichtiging plannen?</p>
            <a href="mailto:info@bmlik.be?subject=Kantoren%201e%20verdieping"
               class="inline-flex mt-4 items-center justify-center rounded-2xl px-5 py-3 bg-neutral-900 text-white hover:bg-neutral-800">
                Neem contact op
            </a>
        </section>
    </div>

    {{-- Alleen slider nodig --}}
    @vite(['resources/js/pages/slider-only.js'])
</x-site.layout>
