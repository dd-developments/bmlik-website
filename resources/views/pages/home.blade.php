<x-site.layout title="Home" section="home">
    <x-site.section-header section="Home" title="Welkom!" />

    @php($brand = '#9A2339')

    <div class="mx-auto max-w-7xl mt-6 px-4 sm:px-6 lg:px-8 py-6">


        {{-- Header / subtitel --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-brand-900">Nieuws & Updates</h1>
            <p class="text-brand-600">Laatste berichten uit de gemeenschap</p>
        </div>

        {{-- Cards grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <x-site.post-card :post="$post" />
            @empty
                <p class="text-brand-700">Nog geen berichten.</p>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $posts->onEachSide(1)->links() }}
        </div>
    </div>
</x-site.layout>
