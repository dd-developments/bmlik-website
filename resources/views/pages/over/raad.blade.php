@php
    // volgorde: Guido vóór voorzitter; voorzitter daarna, centraal met colspan 3
    $leden = [
        ['naam' => 'Bhutani Sanghmitra'],
        ['naam' => 'Cammaert Guy'],
        ['naam' => 'Castermans Samira'],
        ['naam' => 'Crivit Robbert'],
        ['naam' => 'De Vuyst Jolien'],
        ['naam' => 'Decombel Guido'],

        // voorzitter
        ['naam' => 'Vandenheede Luc', 'voorzitter' => true, 'email' => 'lucevdh1@gmail.com'],

        // rest
        ['naam' => 'Demey Jo'],
        ['naam' => 'Fostier Robin'],
        ['naam' => 'Jacobs Christine'],
        ['naam' => 'Peeters Herman'],
        ['naam' => 'Rassaert Wendy'],
        ['naam' => 'Van Lancker Anne'],
    ];
    $brand = '#9A2339'
@endphp
{{-- Over ons – Raad van Bestuur --}}
<x-site.layout :title="'Raad van Bestuur'" :section="'over'">
    <x-site.section-header section="Over ons" title="Raad van Bestuur" />


    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid gap-12 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 place-items-center">


            @foreach($leden as $lid)
                @php
                    $firstName = strtolower(\Illuminate\Support\Str::before($lid['naam'], ' '));
                    $image = asset("images/board/{$firstName}.jpg"); // pas extensie aan indien nodig
                    $isVoorzitter = $lid['voorzitter'] ?? false;
                @endphp

                @if($isVoorzitter)
                    {{-- Voorzitter: midden van rij 2, breedte 3 kolommen op desktop --}}
                    <div class="col-span-1 sm:col-span-2 md:col-span-2 lg:col-span-3 lg:col-start-2
                                flex flex-col items-center text-center space-y-4">
                        <div class="relative h-48 w-48 rotate-45 overflow-hidden ring-4 ring-[#9A2339] shadow-lg">
                            <img
                                src="{{ asset('images/board/Luc.jpg') }}"
                                alt="{{ $lid['naam'] }}"
                                class="-rotate-45 object-cover h-full w-full scale-110"
                                width="240" height="240" loading="lazy"
                            >
                        </div>
                        <div>
                            <h2 class="text-2xl font-semibold text-neutral-900">{{ $lid['naam'] }}</h2>
                            <p class="text-[#9A2339] font-serif">Voorzitter</p>
                            @if(!empty($lid['email']))
                                <a href="mailto:{{ $lid['email'] }}"
                                   class="text-sm text-[#9A2339] underline underline-offset-2 hover:no-underline">
                                    {{ $lid['email'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    {{-- Gewoon lid --}}
                    <article class="flex flex-col items-center text-center space-y-3 group">
                        <div class="relative">
                            <img
                                src="{{ $image }}"
                                alt="{{ $lid['naam'] }}"
                                class="h-32 w-32 rounded-full object-cover ring-2 ring-[#9A2339] transition duration-300 group-hover:scale-105 group-hover:ring-4"
                                width="128" height="128" loading="lazy"
                            >
                        </div>
                        <h4 class="text-lg font-medium text-neutral-900">{{ $lid['naam'] }}</h4>
                    </article>
                @endif
            @endforeach
        </div>
    </section>
</x-site.layout>
