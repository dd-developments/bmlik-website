
<x-site.layout :title="'Werking'" :section="'werking'">
    <x-site.section-header
        section="Werking"
        title="Onze Werking!"/>

    <div class="max-w-5xl mx-auto px-4 mt-10 sm:px-6 space-y-12 py-8">
        {{-- Slider --}}
        <x-site.slider dir="images/sfeerbeelden" :interval="5000" height="h-[260px] sm:h-[360px] md:h-[460px]" :shuffle="false" />

        {{-- Section 1 --}}
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold text-[#9A2339]">Wat doen we?</h2>
            <div class="prose prose-neutral max-w-none">
                <p>De Beweging van Mensen met Laag Inkomen en Kinderen is een vzw waar de armoedeproblematiek benaderd
                    wordt in dialoog met mensen die in armoede leven.</p>
                <p>De Beweging werkt met vrijwilligers onder de noemer van ‘een vereniging van generatiearmen en
                    medestanders’ met de intentie om alle armsten te bereiken en hen te steunen in hun strijd tegen
                    miserie en extreme armoede.</p>
            </div>
        </section>

        {{-- Section 2 --}}
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold text-[#9A2339]">Wat proberen we te bereiken?</h2>
            <div class="prose prose-neutral max-w-none">
                <p>De resultaten van bijeenkomsten waar ‘armen het woord nemen’ ...</p>
                <p>Het op gang brengen van duurzame en structurele verbeteringen ...</p>
            </div>
        </section>

        {{-- Section 3 --}}
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold text-[#9A2339]">Hoe doen we dat?</h2>
            <div class="prose prose-neutral max-w-none">
                <p>In kernbijeenkomsten en via huisbezoeken ...</p>
                <p>De gedeelde kennisopbouw resulteert in dialoogbundels ...</p>
            </div>
        </section>

        {{-- Section 4 --}}
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold text-[#9A2339]">Hoe gedragen we ons hierbij?</h2>
            <div class="prose prose-neutral max-w-none">
                <p>Discreet, in vertrouwen en met respect ...</p>
            </div>
        </section>

        {{-- CTA’s --}}
        <section class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                @include('components.site.embed.donatiebanner')
            </div>
            <div
               class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                @include('components.site.embed.vrijwilligers-banner')   </div>
        </section>
    </div>
</x-site.layout>
