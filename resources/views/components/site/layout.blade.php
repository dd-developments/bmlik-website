@props(['title' => null, 'section' => null])

    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? "$title | " : '' }}{{ config('app.name', 'BMLIK') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @livewireStyles
    @filamentStyles
</head>
<body class="min-h-dvh bg-white text-neutral-900 antialiased">
<header class="border-b border-neutral-200" x-data="{ mobileOpen:false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-3" aria-label="BMLIK">
                <img src="{{ asset('images/logo_bmlik.png') }}" alt="BMLIK" class="h-16 w-auto shrink-0" />
            </a>

            {{-- Desktop navigation --}}
            <nav class="hidden md:flex items-center gap-8 whitespace-nowrap">
                <x-site.nav.link :href="route('home')" :active="$section==='home'">Home</x-site.nav.link>

                <x-site.nav.dropdown label="Over ons"
                                     :active="Str::startsWith(request()->route()->getName(), 'over.')">
                    <x-site.nav.dropdown-item :href="route('over.index')" :active="request()->routeIs('over.index')">Over ons</x-site.nav.dropdown-item>
                    <x-site.nav.dropdown-item :href="route('over.visie')" :active="request()->routeIs('over.visie')">Visie &amp; Missie</x-site.nav.dropdown-item>
                    <x-site.nav.dropdown-item :href="route('over.medewerkers')" :active="request()->routeIs('over.medewerkers')">Medewerkers</x-site.nav.dropdown-item>
                    <x-site.nav.dropdown-item :href="route('over.raad')" :active="request()->routeIs('over.raad')">Raad van Bestuur</x-site.nav.dropdown-item>
                </x-site.nav.dropdown>

                <x-site.nav.werking-dropdown />
                <x-site.nav.link :href="route('vrijwilligerswerk')" :active="$section==='vrijwilligerswerk'">Vrijwilligerswerk</x-site.nav.link>
                <x-site.nav.link :href="route('nieuwsbrieven')" :active="$section==='nieuwsbrieven'">Nieuwsbrieven</x-site.nav.link>
                <x-site.nav.link :href="route('steun')" :active="$section==='steun'">Steun ons</x-site.nav.link>

                <x-site.nav.dropdown label="Projecten">
                    @forelse($navProjects ?? [] as $p)
                        <x-site.nav.dropdown-item href="{{ route('projects.show', $p->slug) }}">{{ $p->title }}</x-site.nav.dropdown-item>
                    @empty
                        <x-site.nav.dropdown-item href="{{ route('projects.index') }}">Alle projecten</x-site.nav.dropdown-item>
                    @endforelse
                    <x-site.nav.dropdown-item href="{{ route('projects.index') }}" class="font-medium">Alle projecten</x-site.nav.dropdown-item>
                </x-site.nav.dropdown>

                <x-site.nav.rent-dropdown />
                <x-site.nav.link :href="route('contact')" :active="$section==='contact'">Contact</x-site.nav.link>
            </nav>

            {{-- Mobile hamburger --}}
            <button
                class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-neutral-800 hover:bg-neutral-100"
                @click="mobileOpen = !mobileOpen"
                aria-label="Open menu"
            >
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu panel --}}
    <nav
        x-cloak
        x-show="mobileOpen"
        x-transition
        class="md:hidden border-t border-neutral-200 bg-white"
    >
        <div class="px-4 py-4 space-y-2">
            <x-site.nav.link :href="route('home')" :active="$section==='home'">Home</x-site.nav.link>
            <x-site.nav.link :href="route('over.index')">Over ons</x-site.nav.link>
            <x-site.nav.link :href="route('vrijwilligerswerk')">Vrijwilligerswerk</x-site.nav.link>
            <x-site.nav.link :href="route('nieuwsbrieven')">Nieuwsbrieven</x-site.nav.link>
            <x-site.nav.link :href="route('steun')">Steun ons</x-site.nav.link>
            <x-site.nav.link :href="route('projects.index')">Projecten</x-site.nav.link>
            <x-site.nav.link :href="route('contact')">Contact</x-site.nav.link>

        </div>
    </nav>
</header>


@isset($header)
    <div class="bg-neutral-50 border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            {{ $header }}
        </div>
    </div>
@endisset

<main class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    {{ $slot }}
</main>

<x-site.embed.footer :nav-projects="$navProjects ?? []" />

@livewireScripts
@filamentScripts
</body>
</html>
