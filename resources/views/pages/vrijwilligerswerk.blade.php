<x-site.layout :title="'Vrijwilligerswerk'" :section="'vrijwilligerswerk'">
    <x-site.section-header
        title="Wordt vrijwilliger!"
        section="Vrijwilligerswerk"
        align="center"
    />

    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid gap-12 lg:grid-cols-12">
            {{-- Links + content --}}
            <div class="lg:col-span-7 space-y-8">
                <header class="space-y-4">
                    <h2 class="text-[#9A2339] text-2xl font-semibold">Maak mee het verschil</h2>
                    <p class="text-neutral-800 leading-relaxed">
                        De strijd tegen armoede is nog niet gestreden. Laat ons onze krachten bundelen om het verschil te maken!
                        Versterk ons vrijwilligersteam — we zoeken betrokken en geëngageerde mensen.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('over.visie') }}"
                           class="inline-flex items-center rounded-xl bg-[#9A2339] px-4 py-2 text-white hover:opacity-95 transition">
                            Lees onze missie
                        </a>
                        <a href="https://www.giveaday.be/nl-be/gent/organisatie/bmlik/11952" target="_blank" rel="noopener"
                           class="inline-flex items-center rounded-xl ring-1 ring-[#9A2339] px-4 py-2 text-[#9A2339] hover:bg-[#9A2339]/5 transition">
                            Alle vacatures op Give a Day
                            <svg class="ml-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M12.5 3h4a.5.5 0 0 1 .5.5v4a.75.75 0 1 1-1.5 0V5.56l-8.22 8.22a.75.75 0 0 1-1.06-1.06L14.44 4.5H12.5a.75.75 0 0 1 0-1.5z"/>
                                <path d="M4 5a2 2 0 0 0-2 2v7.5A2.5 2.5 0 0 0 4.5 17h7.5a2 2 0 0 0 2-2V11a.75.75 0 0 1 1.5 0v4a3.5 3.5 0 0 1-3.5 3.5H4.5A4 4 0 0 1 .5 14.5V7A3 3 0 0 1 4 4h4a.75.75 0 0 1 0 1.5H4z"/>
                            </svg>
                        </a>
                    </div>
                </header>

                {{-- Vacaturelijst --}}
                @php
                    $vacatures = [
                        ['titel'=>'Accountant/boekhouder', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/accountant-boekhouder-met-kennis-van-exact-online/56038'],
                        ['titel'=>'Digitale nieuwsbriefbeheerder', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/digitale-nieuwsbriefbeheerder/56037'],
                        ['titel'=>'Ondersteuner voor de Middengroep', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/ondersteuner-voor-de-middengroep/56036'],
                        ['titel'=>'Ondersteuner team cultuur en vrije tijd', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/ondersteuner-team-cultuur-en-vrije-tijd/56029'],
                        ['titel'=>'Ondersteuner team onderwijs', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/ondersteuner-team-onderwijs/56028'],
                        ['titel'=>'Ondersteuner team gezondheid', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/ondersteuner-team-gezondheid/56027'],
                        ['titel'=>'Vrijwilliger layout nieuwsbrief', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/vrijwilliger-layout-nieuwsbrief/56035'],
                        ['titel'=>'Webmaster', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/webmaster/56034'],
                        ['titel'=>'Verslagnemer', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/verslagnemer/56026'],
                        ['titel'=>'Babysit', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/babysit/56024'],
                        ['titel'=>'Promotiemedewerker', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/promotiemedewerker/56016'],
                        ['titel'=>'Klusjesman/-vrouw', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/klusjesman-of-vrouw/56019'],
                        ['titel'=>'Chauffeur met eigen wagen', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/chauffeur-met-eigen-wagen/56022'],
                        ['titel'=>'Begeleider activiteiten en uitstappen', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/begeleider-activiteiten-en-uitstappen/56021'],
                        ['titel'=>'Vrijwilliger ontmoeting', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/vrijwilliger-ontmoeting/56033'],
                        ['titel'=>'Vrijwilliger onthaal', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/vrijwilliger-onthaal/56032'],
                        ['titel'=>'Vrijwilliger sociale media', 'url'=>'https://www.giveaday.be/nl-be/gent/vrijwilligerswerk/vrijwilliger-sociale-media/56030'],
                    ];
                @endphp

                <div class="rounded-2xl ring-1 ring-neutral-200">
                    <ul class="divide-y divide-neutral-200">
                        @foreach($vacatures as $v)
                            <li>
                                <a href="{{ $v['url'] }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-between gap-4 px-4 py-3 hover:bg-neutral-50 group">
                                    <span class="flex items-center gap-3">
                                        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-[#9A2339]/80"></span>
                                        <span class="text-neutral-800 group-hover:text-[#9A2339] transition">
                                            {{ $v['titel'] }}
                                        </span>
                                    </span>
                                    <svg class="h-4 w-4 text-neutral-400 group-hover:text-[#9A2339] transition"
                                         viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M12.5 3h4a.5.5 0 0 1 .5.5v4a.75.75 0 1 1-1.5 0V5.56l-8.22 8.22a.75.75 0 0 1-1.06-1.06L14.44 4.5H12.5a.75.75 0 0 1 0-1.5z"/>
                                        <path d="M4 5a2 2 0 0 0-2 2v7.5A2.5 2.5 0 0 0 4.5 17h7.5a2 2 0 0 0 2-2V11a.75.75 0 0 1 1.5 0v4a3.5 3.5 0 0 1-3.5 3.5H4.5A4 4 0 0 1 .5 14.5V7A3 3 0 0 1 4 4h4a.75.75 0 0 1 0 1.5H4z"/>
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>


            </div>

            {{-- Afbeelding rechts --}}
            <aside class="lg:col-span-5 lg:pl-4">


             @include('components.site.embed.vrijwilligers-cta')
            </aside>
        </div>
    </section>
</x-site.layout>
