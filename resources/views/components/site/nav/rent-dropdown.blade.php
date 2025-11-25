@props(['active' => false])

<div
    x-data="{ open:false }"
    class="relative inline-block text-left"
    @keydown.escape.window="open = false"
>
    <button
        type="button"
        @click="open = !open"
        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-neutral-100"
        :class="{'bg-neutral-100': open}"
        aria-haspopup="true"
        :aria-expanded="open"
    >
        <span class="font-medium">Te huur</span>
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
            :href="route('zaal.grote')"
            :active="request()->routeIs('zaal.grote')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Grote zaal
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('zaal.zolder')"
            :active="request()->routeIs('zaal.zolder')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Vergaderzaal op zolder
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('huur.kantoor.v1')"
            :active="request()->routeIs('huur.kantoor.v1')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Kantoren – 1e verdieping
        </x-site.nav.dropdown-item>

        <x-site.nav.dropdown-item
            :href="route('huur.kantoor.v2')"
            :active="request()->routeIs('huur.kantoor.v2')"
            @click="$dispatch('nav-dropdown-close'); open=false"
        >
            Kantoren – 2e verdieping
        </x-site.nav.dropdown-item>
    </div>
</div>
