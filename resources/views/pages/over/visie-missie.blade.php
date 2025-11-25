{{-- Over ons – Visie & Missie --}}
<x-site.layout :title="'Visie & Missie'" :section="'over'">
    <x-site.section-header section="Over ons" title="Visie & Missie" />

    @php($brand = '#9A2339')

    <section class="relative isolate overflow-hidden bg-white">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-12 space-y-16">

            {{-- Intro: Wat doen we --}}
            <div class="space-y-4 animate-fadeIn">
                <h2 class="text-[#9A2339] font-semibold text-2xl">Wat doen we?</h2>
                <p class="text-neutral-800 leading-relaxed">
                    De Beweging van Mensen met Laag Inkomen en Kinderen is een vzw waar de armoedeproblematiek
                    benaderd wordt in dialoog met mensen die in armoede leven.
                </p>
                <p class="text-neutral-800 leading-relaxed">
                    De Beweging werkt met vrijwilligers onder de noemer van ‘een vereniging van generatiearmen en
                    medestanders’ met de intentie om alle armsten te bereiken en hen te steunen in hun strijd tegen
                    miserie en extreme armoede.
                </p>
            </div>

            {{-- Wat proberen we te bereiken --}}
            <div class="space-y-4 animate-fadeIn" style="animation-delay:150ms">
                <h2 class="text-[#9A2339] font-semibold text-2xl">Wat proberen we te bereiken?</h2>
                <p class="text-neutral-800 leading-relaxed">
                    De resultaten van bijeenkomsten waar ‘armen het woord nemen’ worden doorgetrokken naar zoveel
                    mogelijk personen en organisaties die zich betrokken weten bij de armoedeproblematiek of er
                    beleidsmatig mee te maken hebben.
                </p>
                <p class="text-neutral-800 leading-relaxed">
                    Het op gang brengen van duurzame en structurele verbeteringen met concrete voorstellen is een
                    voortdurend leer- en ontwikkelingsproces voor de gezinnen en de medewerkers. Vanuit hun
                    beleving en de kracht waarmee zij hun appèl verwoorden worden de armsten in een opbouwende
                    dialoog weerbaarder, waardoor hun zelfvertrouwen vergroot.
                </p>
            </div>

            {{-- Hoe doen we dat --}}
            <div class="space-y-4 animate-fadeIn" style="animation-delay:300ms">
                <h2 class="text-[#9A2339] font-semibold text-2xl">Hoe doen we dat?</h2>
                <p class="text-neutral-800 leading-relaxed">
                    In kernbijeenkomsten en via huisbezoeken worden thematisch dialogen geregistreerd en begeleid.
                </p>
                <p class="text-neutral-800 leading-relaxed">
                    De met elkaar gedeelde kennisopbouw tussen maatschappij, medewerkers en arme gezinnen resulteert
                    in publicatie van dialoogbundels.
                </p>
                <p class="text-neutral-800 leading-relaxed">
                    Vanuit het leren van en met elkaar krijgen alle betrokkenen als meerwaarde een beter inzicht in
                    de problematiek. Het levert een groot aantal gegevens op voor onderzoek omtrent generatiearmoede
                    en een duidelijker zicht op het maatschappelijk wereldbeeld.
                </p>
                <p class="text-neutral-800 leading-relaxed">
                    De medewerkers en de gezinnen brengen getuigenissen om de onwetendheid en de vooringenomenheid
                    tegenover de armoedeproblematiek mee te helpen wegwerken.
                </p>
            </div>

            {{-- Hoe gedragen we ons hierbij --}}
            <div class="space-y-4 animate-fadeIn" style="animation-delay:450ms">
                <h2 class="text-[#9A2339] font-semibold text-2xl">Hoe gedragen we ons hierbij?</h2>
                <p class="text-neutral-800 leading-relaxed">
                    Discreet, in volle vertrouwen en met respect wordt alle informatie gedeeld. Alle medewerkers
                    betonen nederigheid tegenover de inhoudelijk complexe ervaring van mensen die in armoede leven
                    en sterven. Gesteund op de principes van pluralisme en gelijkwaardigheid wordt er overal en
                    voortdurend aandacht gevraagd voor alle mensenrechten.
                </p>
            </div>
        </div>
    </section>
</x-site.layout>
