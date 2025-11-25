{{-- resources/views/pages/werking/vormingen.blade.php --}}
<x-site.layout :title="'Vormingen over armoede'" :section="'werking'">
    <x-site.section-header
        title="Vormingen over armoede"
        subtitle="Vormingen, lezingen en getuigenissen vanuit ervaringskennis — gekoppeld aan praktijk en beleid."
        section="Werking"
        align="center"
    />

    @php($brand = '#9A2339')
    @php($brandLight = '#F6E6EA') {{-- zachte tint van rood --}}

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-14">

        {{-- 2-koloms layout --}}
        <div class="grid gap-10 lg:grid-cols-2 lg:items-start">

            {{-- LINKERKOLOM --}}
            <section class="space-y-10">

                {{-- Intro --}}
                <div class="space-y-6">
                    <h2 class="text-2xl font-semibold text-neutral-900" style="color: {{ $brand }}">
                        Vormingen over armoede
                    </h2>

                    <p class="text-neutral-700 leading-7">
                        BMLIK vzw geeft vormingen, lezingen en getuigenissen over armoede.
                        Mensen met ervaring in armoede en medewerkers van BMLIK gaan in dialoog
                        met teams, scholen, organisaties en beleidsmakers.
                    </p>

                    <p class="text-neutral-700 leading-7">
                        De vormingen vertrekken vanuit echte ervaringen en verbinden die met
                        kaders, cijfers en theoretische handvatten voor de praktijk. Ze zijn
                        bedoeld voor onder andere:
                    </p>

                    <ul class="space-y-2 pl-5 list-disc text-neutral-800">
                        <li>scholen (basis, secundair, volwassenenonderwijs)</li>
                        <li>studenten sociaal werk, gezondheidszorg, lerarenopleiding …</li>
                        <li>hulp- en dienstverleners, welzijnsdiensten, huisvestingsmaatschappijen</li>
                        <li>lokale overheden en beleidsteams</li>
                        <li>jeugdwerk, cultuur- en vrijetijdsorganisaties</li>
                        <li>bedrijven, HR-teams en werkgevers</li>
                    </ul>
                </div>

                {{-- Aanbod --}}
                <div class="rounded-2xl border border-neutral-200 bg-[#f7e9ec] p-6 shadow-sm">
                    <h3 class="text-lg font-semibold mb-3" style="color: {{ $brand }}">Vormingsaanbod</h3>
                    <ul class="space-y-2 list-disc pl-5 text-neutral-800">
                        <li>Leven in armoede — de binnenkant & de buitenkant</li>
                        <li>Armoede en onderwijs</li>
                        <li>Armoede en gezondheid</li>
                    </ul>
                </div>

                {{-- Vorming op maat --}}
                <div class="rounded-2xl border border-neutral-200 bg-[#f7e9ec] p-6 shadow-sm">
                    <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Vorming op maat?</h3>
                    <p class="text-neutral-700 leading-7">
                        Heb je een specifieke vraag of thema? We denken graag mee en werken een traject op maat uit.
                    </p>
                </div>

            </section>

            {{-- RECHTERKOLOM --}}
            <aside class="space-y-10">

                {{-- Tarieven tabel --}}
                <div class="rounded-2xl border border-neutral-200 bg-[#f7e9ec] p-6 shadow-sm">
                    <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">
                        Tarieven vormingen rond armoede
                    </h3>
                    <p class="text-sm text-neutral-600 mb-4">
                        Overzicht van de tarieven per doelgroep en duur van de vorming.
                    </p>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                            <tr class="text-white" style="background: {{ $brand }}">
                                <th class="px-3 py-2 text-left rounded-tl-xl">Doelgroep</th>
                                <th class="px-3 py-2 text-left">Duur</th>
                                <th class="px-3 py-2 text-left rounded-tr-xl">Prijs</th>
                            </tr>
                            </thead>

                            <tbody>

                            {{-- SECUNDAIR --}}
                            @php($rows = [
                                ['1 uur','€ 180'],
                                ['2 uur','€ 200'],
                                ['3 uur','€ 230'],
                                ['4 uur','€ 250'],
                            ])
                            <tr class="bg-{{ $brandLight }}">
                                <td class="px-3 py-3 font-medium" rowspan="4">
                                    Secundair onderwijs (scholieren 1e–3e graad)
                                </td>
                                <td class="px-3 py-2">{{ $rows[0][0] }}</td>
                                <td class="px-3 py-2">{{ $rows[0][1] }}</td>
                            </tr>
                            @foreach(array_slice($rows,1) as $r)
                                <tr class="bg-white">
                                    <td class="px-3 py-2">{{ $r[0] }}</td>
                                    <td class="px-3 py-2">{{ $r[1] }}</td>
                                </tr>
                            @endforeach

                            {{-- HOGER --}}
                            @php($rows2 = [
                                ['1 uur','€ 180'],
                                ['2 uur','€ 200'],
                                ['3 uur','€ 230'],
                                ['4 uur','€ 250'],
                            ])
                            <tr class="bg-{{ $brandLight }}">
                                <td class="px-3 py-3 font-medium" rowspan="4">
                                    Hoger onderwijs (studenten / volwassenenonderwijs)
                                </td>
                                <td class="px-3 py-2">{{ $rows2[0][0] }}</td>
                                <td class="px-3 py-2">{{ $rows2[0][1] }}</td>
                            </tr>
                            @foreach(array_slice($rows2,1) as $r)
                                <tr class="bg-white">
                                    <td class="px-3 py-2">{{ $r[0] }}</td>
                                    <td class="px-3 py-2">{{ $r[1] }}</td>
                                </tr>
                            @endforeach

                            {{-- PROFESSIONALS --}}
                            @php($rows3 = [
                                ['1 uur','€ 250'],
                                ['2 uur','€ 280'],
                                ['3 uur','€ 300'],
                                ['4 uur','€ 320'],
                            ])
                            <tr class="bg-{{ $brandLight }}">
                                <td class="px-3 py-3 font-medium" rowspan="4">
                                    Professionals (volwassenen in professionele context)
                                </td>
                                <td class="px-3 py-2">{{ $rows3[0][0] }}</td>
                                <td class="px-3 py-2">{{ $rows3[0][1] }}</td>
                            </tr>
                            @foreach(array_slice($rows3,1) as $index => $r)
                                <tr class="{{ $loop->last ? 'bg-white' : 'bg-white' }}">
                                    <td class="px-3 py-2 {{ $loop->last ? 'rounded-bl-xl' : '' }}">{{ $r[0] }}</td>
                                    <td class="px-3 py-2 {{ $loop->last ? 'rounded-br-xl' : '' }}">{{ $r[1] }}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Aanvragen --}}
                <div class="rounded-2xl border border-neutral-200 bg-white shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-2" style="color: {{ $brand }}">Een vorming aanvragen?</h3>

                    <p class="text-neutral-700 mb-3">
                        Wil je een vorming of getuigenis aanvragen?
                    </p>

                    <ul class="space-y-2 pl-5 list-disc">
                        <li>
                            Mail naar
                            <a href="mailto:info@bmlik.be"
                               class="text-[#9A2339] underline underline-offset-4 font-medium">
                                info@bmlik.be
                            </a>
                            met:
                        </li>
                        <ul class="pl-6 list-[circle] space-y-1 text-neutral-800">
                            <li>je organisatie en contactgegevens</li>
                            <li>het gewenste thema</li>
                            <li>een voorstel van data en tijdstippen</li>
                            <li>het (geschatte) aantal deelnemers</li>
                        </ul>
                    </ul>

                    <p class="text-sm text-neutral-600 mt-4 leading-6">
                        Er wordt zo snel mogelijk contact opgenomen om een concreet voorstel te doen.
                    </p>

                    <a href="mailto:info@bmlik.be?subject=Aanvraag%20vorming%20armoede"
                       class="inline-flex mt-5 items-center justify-center px-5 py-3 rounded-2xl
                              bg-[#9A2339] text-white hover:bg-[#861f2f] transition font-medium">
                        Vorming aanvragen
                    </a>
                </div>

            </aside>
        </div>
    </div>
</x-site.layout>
