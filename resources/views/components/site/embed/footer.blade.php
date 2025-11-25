@props(['navProjects' => []])

<footer class="mt-16 border-t border-neutral-200">

    {{-- TOP FOOTER --}}
    <div class="bg-[#A11E3A] text-white">
        <div class="max-w-7xl mx-auto px-6 py-12">

            {{-- 3 kolommen gecentreerd als blok --}}
            <div class="grid gap-10 md:grid-cols-3 md:justify-items-center md:text-center">

                {{-- Kolom 1 --}}
                <div class="space-y-4 md:max-w-sm">
                    <div class="flex items-center gap-3 md:justify-center">
                        <img src="{{ asset('images/logo_bmlik.png') }}"
                             alt="BMLIK"
                             class="h-11 w-auto brightness-[10] contrast-200" />

                        <div class="font-semibold leading-tight text-[15px]">
                            Beweging van Mensen<br>
                            met Laag Inkomen en Kinderen vzw
                        </div>
                    </div>

                    <p class="text-sm leading-6 text-white/90">
                        BMLIK VZW zet zich dagelijks in voor mensen met een laag inkomen
                        en hun kinderen. We bouwen aan solidariteit, ondersteuning en
                        gelijke kansen.
                    </p>
                </div>

                {{-- Kolom 2 --}}
                <div class="space-y-4 md:max-w-xs">
                    <div class="text-xs font-semibold tracking-wide uppercase text-white/80">
                        Snel naar
                    </div>

                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('over.index') }}" class="hover:underline underline-offset-4">Over ons</a></li>
                        <li><a href="{{ route('vrijwilligerswerk') }}" class="hover:underline underline-offset-4">Vrijwilligerswerk</a></li>
                        <li><a href="{{ route('steun') }}" class="hover:underline underline-offset-4">Steun ons</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:underline underline-offset-4">Contact</a></li>
                    </ul>
                </div>

                {{-- Kolom 3 --}}
                <div class="space-y-4 md:max-w-xs">
                    <div class="text-xs font-semibold tracking-wide uppercase text-white/80">
                        Contact
                    </div>

                    <div class="space-y-2 text-sm text-white/90 leading-6">
                        <div>
                            <div class="font-medium text-white">BMLIK VZW</div>
                            Nieuwebosstraat 3<br>
                            9000 Gent
                        </div>

                        <div>
                            <a href="mailto:info@bmlik.be" class="hover:underline underline-offset-4">
                                info@bmlik.be
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SOCIALS los en gecentreerd --}}
            <div class="mt-10 flex justify-center gap-4">
                <x-site.nav.social
                    href="https://facebook.com/bmlik"
                    label="Facebook"
                    kind="facebook"
                    class="text-white hover:bg-white/15 bg-white/10 ring-1 ring-white/20
                           w-11 h-11 flex items-center justify-center rounded-full"
                />
                <x-site.nav.social
                    href="https://www.linkedin.com/company/bmlik/about/"
                    label="LinkedIn"
                    kind="linkedin"
                    class="text-white hover:bg-white/15 bg-white/10 ring-1 ring-white/20
                           w-11 h-11 flex items-center justify-center rounded-full"
                    target="_new"
                />
                <x-site.nav.social
                    href="https://vimeo.com/bmlik"
                    label="Vimeo"
                    kind="vimeo"
                    class="text-white hover:bg-white/15 bg-white/10 ring-1 ring-white/20
                           w-11 h-11 flex items-center justify-center rounded-full"
                />
            </div>

        </div>
    </div>

    {{-- BOTTOM BAR --}}
    <div class="bg-[#8f1830] text-white/90 text-xs">
        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-2 md:gap-4 text-center">
                <div class="opacity-90">
                    © {{ now()->year }} Beweging van Mensen met Laag Inkomen en Kinderen vzw.
                </div>

                <div class="hidden md:block opacity-60">•</div>

                <a href="{{ route('privacy') }}"
                   class="underline underline-offset-2 hover:text-white">
                    Privacyverklaring
                </a>

                <div class="hidden md:block opacity-60">•</div>

                <div class="opacity-90">
                    Foto’s zijn licentievrij of eigendom van de Beweging tenzij anders vermeld.
                </div>

                <div class="hidden md:block opacity-60">•</div>

                <div class="opacity-90">
                    Proudly created by dd-development.com
                </div>
            </div>

        </div>
    </div>

</footer>
