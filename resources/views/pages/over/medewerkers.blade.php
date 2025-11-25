<x-site.layout :title="'Medewerkers'" :section="'over'">
    <x-site.section-header section="Over" title="Medewerkers" />

    @php($brand = '#9A2339')

    <section class="mx-auto max-w-5xl px-4 sm:px-6 mt-10 lg:px-8 py-12">
        <div class="grid gap-10 sm:grid-cols-2">
            {{-- Frederik Mortier --}}
            <article class="flex flex-col items-center text-center space-y-4 group">
                <div class="relative">
                    <img
                        src="{{ asset('images/empl/frederik.jpg') }}"
                        alt="Frederik Mortier"
                        class="h-40 w-40 rounded-full object-cover ring-2 ring-[#9A2339] transition duration-300 group-hover:scale-105 group-hover:ring-4"
                        width="160" height="160" loading="lazy"
                    >
                </div>

                <div class="space-y-2">
                    <h3 class="text-xl font-semibold tracking-wide text-neutral-900">
                        Frederik Mortier
                    </h3>
                    <p class="text-[#8B0000] font-serif text-lg leading-snug">
                        Coördinator/verantwoordelijke &amp; vrijwilligerscoach
                    </p>

                    <div class="text-sm text-neutral-700">
                        <p>
                            <a href="mailto:frederik.mortier@bmlik.be"
                               class="text-[#9A2339] underline underline-offset-2 hover:no-underline">
                                frederik.mortier@bmlik.be
                            </a>
                        </p>
                        <p>+32 484 94 07 65</p>
                    </div>
                </div>
            </article>

            {{-- Mathilde Verhelst --}}
            <article class="flex flex-col items-center text-center space-y-4 group">
                <div class="relative">
                    <img
                        src="{{ asset('images/empl/mathilde.jpg') }}"
                        alt="Mathilde Verhelst"
                        class="h-40 w-40 rounded-full object-cover ring-2 ring-[#9A2339] transition duration-300 group-hover:scale-105 group-hover:ring-4"
                        width="160" height="160" loading="lazy"
                    >
                </div>

                <div class="space-y-2">
                    <h3 class="text-xl font-semibold tracking-wide text-neutral-900">
                        Mathilde Verhelst
                    </h3>
                    <p class="text-[#8B0000] font-serif text-lg leading-snug">
                        Groepswerker volwassenenwerking
                    </p>

                    <div class="text-sm text-neutral-700">
                        <p>
                            <a href="mailto:mathilde.verhelst@bmlik.be"
                               class="text-[#9A2339] underline underline-offset-2 hover:no-underline">
                                mathilde.verhelst@bmlik.be
                            </a>
                        </p>
                        <p>+32 486 94 59 84</p>
                    </div>
                </div>
            </article>
        </div>
    </section>
</x-site.layout>
