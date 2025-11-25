<x-site.layout :title="'Projecten'" :section="'projecten'">
    <x-site.section-header section="Projecten" title="Projecten" />

    @php($brand = '#9A2339')
    <section class="max-w-6xl mx-auto px-4 mt-10 py-12 space-y-8">
        <header class="text-center">
            <h3 class="text-4xl font-semibold text-bmlik-red">Ontdek onze lopende en voorbije projecten.</h3>
        </header>

        @if($projects->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <x-project.card :project="$project"/>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @else
            <p class="text-neutral-600 text-center">Er zijn momenteel geen projecten gepubliceerd.</p>
        @endif
    </section>
</x-site.layout>
