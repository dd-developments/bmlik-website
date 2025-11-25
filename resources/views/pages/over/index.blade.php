<x-site.layout :title="'Over ons'" :section="'over'">
    <x-site.section-header section="Over ons" title="Over ons" />

    @php($brand = '#9A2339')

    <section class="grid gap-10 lg:grid-cols-3 mt-10">
        {{-- Intro + criteria --}}
        <article class="prose prose-neutral max-w-none lg:col-span-2">
            <p class="text-neutral-800">
                De Beweging van Mensen met Laag Inkomen en Kinderen is een vzw waar armoede structureel
                bestreden wordt in dialoog met mensen die in armoede leven. De Beweging geeft prioritair
                aandacht aan generatiearmoede, maar richt zich evenzeer tot elke nieuwe vorm van armoede en
                uitsluiting.
            </p>

            <p class="text-neutral-800">
                De Beweging brengt mensen die in armoede leven samen onder de noemer van een
                ‘vereniging waar armen het woord nemen’. We luisteren naar hen en steunen hen in hun
                strijd tegen uitsluiting en extreme armoede. Dialoog is de kern van onze werking, het
                opbouwen van ervaring een gevolg, samen armoede en uitsluiting uitbannen het doel.
                De Beweging maakt bewust deel uit van het Netwerk tegen Armoede en vergroot op die
                manier haar slagkracht in verbondenheid met anderen.
            </p>

            <h2 class="text-2xl font-semibold mt-8">Dit zijn de zes criteria</h2>
            <ol class="list-decimal pl-5 space-y-1 text-neutral-800">
                <li>Armen verenigen zich</li>
                <li>Armen het woord geven</li>
                <li>Werken aan maatschappelijke emancipatie</li>
                <li>Werken aan maatschappelijke structuren</li>
                <li>Dialoog en vorming</li>
                <li>Armen blijven zoeken</li>
            </ol>

            <p class="mt-6 text-neutral-800">
                Meer weten over de zes criteria? Lees er
                <a href="https://netwerktegenarmoede.be/nl/over-ons/onze-visie-en-criteria/onze-6-criteria"
                   target="_blank" rel="noreferrer noopener"
                   class="font-semibold text-[#A11E3A] underline underline-offset-2 hover:no-underline">
                    hier
                </a>
                meer over.
            </p>
        </article>

        {{-- Video (Vimeo) --}}
        <aside class="lg:col-span-1">
            <div class="aspect-video w-full overflow-hidden rounded-xl ring-1 ring-neutral-200 bg-neutral-50">
                <x-site.embed.vimeo id="109574698" title="Over ons – Vimeo"/>
            </div>
        </aside>
    </section>
</x-site.layout>
