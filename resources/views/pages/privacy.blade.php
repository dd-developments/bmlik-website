<x-site.layout :title="'Privacyverklaring'" :section="'info'">
    <x-site.section-header section="Informatie" title="Privacyverklaring" />

    @php($brand = '#9A2339')

    <section class="relative scroll-smooth">
        {{-- Watermerk over de hele pagina --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <img
                src="{{ asset('images/brand/logo-watermark-1600.png') }}"
                alt=""
                class="absolute left-1/2 top-40 -translate-x-1/2 w-[min(70vw,1000px)]"
                style="opacity:0.06"
            >
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10
                    prose prose-neutral dark:prose-invert leading-7
                    prose-p:my-5 prose-ul:my-5 prose-ol:my-5 prose-li:my-1
                    prose-h2:mt-10 prose-h3:mt-8">

            {{-- Intro callout --}}
            <div class="rounded-2xl border border-neutral-200 bg-white/70 backdrop-blur p-5 mb-8">
                <p class="m-0 text-sm text-neutral-700 text-center">
                    Hieronder vind je de volledige privacyverklaring van <strong>BMLIK VZW</strong>.
                </p>
            </div>

            {{-- Inhoudsopgave --}}
            <nav aria-label="Inhoudsopgave" class="relative mb-10 rounded-2xl border border-neutral-200 bg-white/70 backdrop-blur p-5">
                <div class="text-xs uppercase tracking-wide font-semibold text-neutral-500 mb-2">Inhoud</div>
                <ul class="grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm leading-6 m-0">
                    <li><a class="hover:underline" href="#wie-we-zijn">Wie we zijn</a></li>
                    <li><a class="hover:underline" href="#doel-en-principes">Doel & principes</a></li>
                    <li><a class="hover:underline" href="#contact">Contact</a></li>
                    <li><a class="hover:underline" href="#doelpubliek">Aan wie gericht</a></li>
                    <li><a class="hover:underline" href="#verwerkingen">Waarvoor & welke gegevens</a></li>
                    <li><a class="hover:underline" href="#bron-en-gebruik">Hoe we gegevens bekomen & gebruiken</a></li>
                    <li><a class="hover:underline" href="#bewaartermijn">Bewaartermijn</a></li>
                    <li><a class="hover:underline" href="#beveiliging-en-rechten">Beveiliging & jouw rechten</a></li>
                    <li><a class="hover:underline" href="#klachten">Klachten</a></li>
                    <li><a class="hover:underline" href="#wijzigingen">Wijzigingen</a></li>
                </ul>
            </nav>


            {{-- 1. Wie we zijn --}}
            <section id="wie-we-zijn" class="scroll-mt-28 mt-7">
                <h2 class="!mt-0 text-xl font-semibold mb-2" style="color: {{ $brand }}">
                    PRIVACYVERKLARING en gegevensverwerking Beweging van Mensen met laag inkomen en kinderen
                </h2>
                <p>
                    BMLIK VZW hecht veel waarde aan de bescherming van uw persoonsgegevens (en dat uw privacy wordt gerespecteerd).
                    In deze privacyverklaring willen we heldere en transparante informatie geven over welke gegevens we verzamelen en hoe wij omgaan met persoonsgegevens.
                    Wij doen er alles aan om uw privacy te waarborgen en gaan daarom zorgvuldig om met persoonsgegevens.
                    BMLIK VZW houdt zich in alle gevallen aan de toepasselijke wet- en regelgeving, waaronder de Algemene Verordening Gegevensbescherming (Verordening EU 2016/679).
                </p>
            </section>

            {{-- 2. Doel & principes --}}
            <section id="doel-en-principes" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Onze principes</h3>
                <ul>
                    <li>Uw persoonsgegevens verwerken in overeenstemming met het doel waarvoor deze zijn verstrekt, deze doelen en type persoonsgegevens zijn beschreven in deze privacyverklaring;</li>
                    <li>Verwerking van uw persoonsgegevens beperkt is tot enkel die gegevens welke minimaal nodig zijn voor de doeleinden waarvoor ze worden verwerkt;</li>
                    <li>Vragen om uw uitdrukkelijke toestemming als wij deze nodig hebben voor de verwerking van uw persoonsgegevens;</li>
                    <li>Passende technische en organisatorische maatregelen hebben genomen zodat de beveiliging van uw persoonsgegevens gewaarborgd is;</li>
                    <li>Geen persoonsgegevens doorgeven aan andere partijen, tenzij dit nodig is voor uitvoering van de doeleinden waarvoor ze zijn verstrekt;</li>
                    <li>Op de hoogte zijn van uw rechten omtrent uw persoonsgegevens, u hierop willen wijzen en deze respecteren.</li>
                </ul>
            </section>

            {{-- 3. Contact --}}
            <section id="contact" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Vragen of contact</h3>
                <p>
                    Als organisatie zijn wij verantwoordelijk voor de verwerking van uw persoonsgegevens.
                    Indien u na het doornemen van onze privacyverklaring, of in algemenere zin, vragen heeft hierover of contact met ons wenst op te nemen kan dit via onderstaande contactgegevens:
                </p>
                <div class="not-prose mt-4 rounded-2xl border border-neutral-200 bg-white/70 p-5">
                    <div class="font-medium">BMLIK VZW</div>
                    <div>Nieuwebosstraat 3, 9000 Gent</div>
                    <div><a href="mailto:info@bmlik.be" class="text-neutral-900 underline hover:no-underline">info@bmlik.be</a></div>
                </div>
            </section>

            {{-- 4. Doelpubliek --}}
            <section id="doelpubliek" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Aan wie is deze privacyverklaring gericht?</h3>
                <p>Deze privacyverklaring is van toepassing op al onze huidige en vroegere leden en vrijwilligers.</p>
            </section>

            {{-- 5. Verwerkingen --}}
            <section id="verwerkingen" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Waarvoor verwerken wij welke persoonsgegevens?</h3>
                <p>Uw persoonsgegevens worden verwerkt ten behoeve van de volgende doeleinden en rechtsgronden:</p>
                <ul>
                    <li>Het versturen van informatie over onze activiteiten, nieuwsbrieven en uitnodigingen (gerechtvaardigd belang)</li>
                    <li>Opmaken offertes en facturatie (indien nodig)</li>
                </ul>
                <p>
                    Zoverre de verwerking van persoonsgegevens plaatsvindt op basis van toestemming, heeft u steeds het recht om de gegeven toestemming terug trekken.
                    Voor de bovenstaande doelstellingen kunnen wij de volgende persoonsgegevens van u vragen en/of verwerken:
                </p>
                <ul class="font-medium">
                    <li>Persoonlijke identiteitsgegevens : naam, voornaam, adres</li>
                    <li>Privé contactgegevens : telefoonnummer, e-mail adres</li>
                    <li>Identiteitsgegevens uitgegeven door overheid : identiteitskaartnummer, rijksregisternummer</li>
                    <li>Financiële bijzonderheden (o.a. rekeningnummer, betalingen, …)</li>
                    <li>Beeldmateriaal (foto’s, video’s, opnames, …)</li>
                </ul>
            </section>

            {{-- 6. Bron & gebruik --}}
            <section id="bron-en-gebruik" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Hoe we gegevens bekomen & gebruiken</h3>
                <p>
                    We verzamelen enkel persoonsgegevens die u zelf aan ons meedeelt op verschillende wijzen
                    (o.a. inschrijvingsformulieren, invul- en contactformulieren op onze website, persoonlijk/telefonisch/email contact, …).
                    Wij verzamelen geen persoonsgegevens via derden.
                </p>
                <p>
                    We gebruiken de verzamelde gegevens alleen voor de doeleinden waarvoor we de gegevens hebben verkregen.
                    Op geen enkel moment verkopen of verhuren wij uw persoonsgegevens aan derde partijen.
                </p>
                <p>
                    Wij geven uw contactgegevens ook nooit door aan derden voor commerciële doeleinden. Wij kunnen persoonsgegevens wel delen met andere derden indien jij ons hier toestemming voor geeft.
                    U heeft het recht deze toestemming ten allen tijde in te trekken.
                </p>
            </section>

            {{-- 7. Bewaartermijn --}}
            <section id="bewaartermijn" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Bewaartermijn</h3>
                <p>
                    BMLIK VZW bewaart persoonsgegevens niet langer dan noodzakelijk voor het realiseren van het doel waarvoor deze zijn verstrekt,
                    met in acht name van de termijn die noodzakelijk is om aan de wettelijke vereisten te voldoen.
                    Bewaartermijnen kunnen evenwel per doel verschillen.
                    BMLIK VZW verbindt zich ertoe de gegevens niet langer bij te houden dan:
                    <strong>maximaal 5 jaar na laatste gebruik (of beëindiging van de samenwerking)</strong>.
                </p>
            </section>

            {{-- 8. Beveiliging & rechten --}}
            <section id="beveiliging-en-rechten" class="scroll-mt-28 mt-7">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Beveiliging van de gegevens & jouw rechten</h3>
                <p>
                    BMLIK VZW heeft passende technische en organisatorische maatregelen genomen om uw persoonsgegevens te beschermen tegen onrechtmatige toegang,
                    gebruik, verlies of openbaarmaking. Mocht zich er toch een incident voordoen waarbij uw gegevens betrokken zijn,
                    dan word u persoonlijk verwittigd in de door de wet voorziene omstandigheden.
                </p>
                <p>
                    <strong>Uw rechten omtrent uw gegevens:</strong> U heeft recht van inzage en kopie van de persoonsgegevens die op u betrekking hebben.
                    U heeft recht op verbetering en aanvulling wanneer uw gegevens onjuist of onvolledig zijn.
                    U heeft het recht op verwijdering van de persoonsgegevens welke wij van u ontvangen hebben, en die niet langer strikt noodzakelijk zijn
                    voor de doeleinden waarvoor ze werden verwerkt. Wij behouden ons wel het recht voor te bepalen of uw verzoek gerechtvaardigd is.
                </p>
                <p>
                    U heeft het recht op beperking van gegevensverwerking: indien u bezwaar heeft tegen de verwerking van bepaalde gegevens,
                    kan u vragen om deze verwerking te stoppen. Tevens kunt u bezwaar (verzet) maken tegen de manier waarop bepaalde persoonsgegevens
                    van u verwerkt worden. Zo heeft u het recht u te verzetten tegen het gebruik van je persoonsgegevens voor direct marketing-doeleinden
                    (via uitschrijfmogelijkheden in e-mails)
                </p>
                <p>
                    Ook heeft u het recht om de door u verstrekte gegevens door ons te laten overdragen aan uzelf of in opdracht van u direct aan een andere partij.
                </p>
                <p>
                    Via het adres bovenaan deze privacyverklaring kan je ons contacteren om uw rechten uit te oefenen,
                    vergezeld van een motivatie voor uw vraag. Wij kunnen u vragen om u te legitimeren voordat wij gehoor kunnen geven aan voornoemde verzoeken.
                    Er wordt geen enkele categorie van personen onderworpen aan eender welke vorm van geautomatiseerde besluitvorming of profilering.
                </p>
            </section>

            {{-- 9. Klachten --}}
            <section id="klachten" class="scroll-mt-28 mt-7 ">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Klachten</h3>
                <p>
                    Mocht u een klacht hebben over de verwerking van uw persoonsgegevens of over de uitoefening van uw rechten
                    dan vragen wij u hierover direct contact met ons op te nemen.
                    U heeft altijd het recht een klacht in te dienen bij de toezichthoudende autoriteit op het gebied van privacy bescherming:
                </p>
                <div class="not-prose mt-4 rounded-2xl border border-neutral-200 bg-white/70 p-5">
                    <div class="font-medium">Gegevensbeschermingsautoriteit (GBA)</div>
                    <div>Drukpersstraat 35, 1000 Brussel</div>
                    <div><a href="mailto:commission@privacycommission.be" class="text-neutral-900 underline hover:no-underline">commission@privacycommission.be</a></div>
                </div>
            </section>

            {{-- 10. Wijzigingen --}}
            <section id="wijzigingen" class="scroll-mt-28 mt-7 mb-10">
                <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Wijzigingen aan onze privacyverklaring</h3>
                <p>
                    BMLIK VZW kan zijn privacyverklaring steeds aanpassen. Van deze wijziging zullen we een aankondiging doen op onze website.
                </p>
                {{-- Scroll to top --}}
                <div
                    x-data="{ visible: false }"
                    x-init="window.addEventListener('scroll', () => {
        visible = window.scrollY > 400;
    })"
                >
                    <button
                        x-show="visible"
                        x-transition.opacity
                        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        class="fixed bottom-6 right-6 z-50
               bg-neutral-900 text-white shadow-lg shadow-black/20
               hover:bg-neutral-700 transition
               w-12 h-12 rounded-full flex items-center justify-center"
                        aria-label="Scroll naar boven"
                    >
                        <svg class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M10 3a1 1 0 00-.7.29l-6 6a1 1 0 001.4 1.42L9 6.41V17a1 1 0 102 0V6.41l4.3 4.3a1 1 0 001.4-1.42l-6-6A1 1 0 0010 3z"
                                  clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </section>
        </div>
    </section>
</x-site.layout>
