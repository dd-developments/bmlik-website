{{-- resources/views/components/site/nav/werking-dropdown.blade.php --}}
@props(['active' => false])

<div
    x-data="{ open:false }"
    class="relative inline-block text-left"
    @keydown.escape.window="open = false"
    @nav-dropdown-close.window="open = false"
>
    <button
        type="button"
        @click="open = !open"
        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-neutral-100"
        :class="{'bg-neutral-100': open}"
        aria-haspopup="true"
        :aria-expanded="open"
    >
        <span class="font-medium">Werking</span>
        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 01.53-.21h8.5a.75.75 0 01.53 1.28l-4.25 4a.75.75 0 01-1.06 0l-4.25-4a.75.75 0 010-1.07z" clip-rule="evenodd"/>
        </svg>
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition.origin.top.left
        @click.outside="open = false"
        class="absolute left-0 z-50 w-64 mt-2 rounded-2xl bg-white shadow-lg ring-1 ring-neutral-200 p-2"
        role="menu" aria-orientation="vertical" tabindex="-1"
    >
        <x-site.nav.dropdown-item
            :href="route('werking.index')"
            :active="request()->routeIs('werking.index')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Werking
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('werking.dossiers')"
            :active="request()->routeIs('werking.dossiers')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Dossiers
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('werking.thema')"
            :active="request()->routeIs('werking.thema')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Themawerking
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('werking.1710')"
            :active="request()->routeIs('werking.1710')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            17/10
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('werking.programma')"
            :active="request()->routeIs('werking.programma')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Programma
        </x-site.nav.dropdown-item>
        <x-site.nav.dropdown-item
            :href="route('werking.vormingen')"
            :active="request()->routeIs('werking.vormingen')"
        >
            Vormingen
        </x-site.nav.dropdown-item>

    </div>
</div>
