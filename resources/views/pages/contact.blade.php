<x-site.layout :title="'Contact'" :section="'contact'">
    <x-site.section-header
        section="Contact"
        title="Contacteer ons!"/>

    <section class="mx-auto max-w-6xl mt-10 px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        {{-- Info + formulier --}}
        <div class="grid gap-10 lg:grid-cols-2">
            {{-- Contactinfo --}}
            <div class="space-y-8">
                <div class="space-y-2">
                    <h2 class="text-2xl font-semibold text-[#9A2339]">BMLIK</h2>
                    <p class="text-neutral-800 leading-relaxed">
                        Beweging van Mensen met Laag Inkomen en Kinderen<br>
                        Huis van de Mensenrechten<br>
                        Nieuwebosstraat 3, 9000 Gent
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    {{-- Frederik --}}
                    <div class="rounded-2xl bg-[#9A2339]/5 p-5 ring-1 ring-[#9A2339]/15">
                        <h3 class="font-semibold text-neutral-900">Frederik Mortier</h3>
                        <p class="text-sm text-[#9A2339] font-serif">Coördinator / Vrijwilligerscoach</p>
                        <ul class="mt-2 space-y-1 text-sm text-neutral-800">
                            <li><a href="tel:+32484940765" class="hover:text-[#9A2339]">+32 484 94 07 65</a></li>
                            <li><a href="mailto:frederik.mortier@bmlik.be" class="hover:text-[#9A2339]">frederik.mortier@bmlik.be</a></li>
                        </ul>
                    </div>

                    {{-- Mathilde --}}
                    <div class="rounded-2xl bg-[#9A2339]/5 p-5 ring-1 ring-[#9A2339]/15">
                        <h3 class="font-semibold text-neutral-900">Mathilde Verhelst</h3>
                        <p class="text-sm text-[#9A2339] font-serif">Groepswerker volwassenwerking</p>
                        <ul class="mt-2 space-y-1 text-sm text-neutral-800">
                            <li><a href="tel:+32486945984" class="hover:text-[#9A2339]">+32 486 94 59 84</a></li>
                            <li><a href="mailto:mathilde.verhelst@bmlik.be" class="hover:text-[#9A2339]">mathilde.verhelst@bmlik.be</a></li>
                        </ul>
                    </div>
                </div>

                {{-- Openingsuren --}}
                <div class="rounded-2xl bg-neutral-50 p-5 ring-1 ring-neutral-200">
                    <h3 class="font-semibold text-neutral-900">Openingsuren</h3>
                    <p class="mt-2 text-sm text-neutral-800">ma | di | do  09u00 – 13u00</p>
                </div>

                {{-- Extra link --}}
                <p class="text-sm text-neutral-700">
                    Op zoek naar een specifieke medewerker? Bekijk de
                    <a href="{{ route('over.medewerkers') }}" class="text-[#9A2339] underline underline-offset-2 hover:no-underline">
                        medewerkerspagina
                    </a>.
                </p>
            </div>
            @if (session('success'))
                <div class="rounded-lg bg-green-50 p-4 text-green-800 ring-1 ring-green-200">
                    {{ session('success') }}
                </div>
            @endif
            {{-- Contactformulier --}}
            <form method="POST" action="{{ route('contact.send') }}"
                  class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-neutral-200 space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-neutral-700">Naam *</label>
                    <input type="text" id="name" name="name" required
                           class="mt-1 w-full rounded-md border-neutral-300 shadow-sm focus:border-[#9A2339] focus:ring-[#9A2339]">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700">E-mail *</label>
                    <input type="email" id="email" name="email" required
                           class="mt-1 w-full rounded-md border-neutral-300 shadow-sm focus:border-[#9A2339] focus:ring-[#9A2339]">
                </div>
                <div>
                    <label for="subject" class="block text-sm font-medium text-neutral-700">Onderwerp</label>
                    <input type="text" id="subject" name="subject"
                           class="mt-1 w-full rounded-md border-neutral-300 shadow-sm focus:border-[#9A2339] focus:ring-[#9A2339]">
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium text-neutral-700">Bericht</label>
                    <textarea id="message" name="message" rows="5"
                              class="mt-1 w-full rounded-md border-neutral-300 shadow-sm focus:border-[#9A2339] focus:ring-[#9A2339]"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-[#9A2339] px-5 py-2 text-white font-medium hover:opacity-90 transition">
                        Verzend
                    </button>
                </div>
            </form>
        </div>

        {{-- Google Maps --}}
        <div class="overflow-hidden rounded-2xl ring-1 ring-neutral-200">
            <iframe
                src="https://www.google.com/maps?q=Nieuwebosstraat+3,+9000+Gent&output=embed"
                width="100%" height="400" style="border:0;" allowfullscreen loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    </section>
</x-site.layout>
