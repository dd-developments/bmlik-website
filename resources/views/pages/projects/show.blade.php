<x-site.layout :title="$project->title" :section="'projecten'">
    <x-site.section-header
        :title="$project->title"
        section="Projecten"
    />

    @php($brand = '#9A2339')
    <section class="max-w-5xl mx-auto px-4 mt-10 py-12 space-y-8">
        <header class="space-y-2">
            <h1 class="text-4xl font-semibold text-bmlik-red">{{ $project->title }}</h1>
            @if($project->excerpt)
                <p class="text-neutral-600">{{ $project->excerpt }}</p>
            @endif
        </header>

        @if($project->cover_image)
            <img src="{{ asset('images/projecten/' . $project->cover_image) }}"
                 alt="{{ $project->title }}"
                 class="rounded-xl shadow-md w-full object-cover">
        @endif

        @if($project->body)
            <article class="prose prose-neutral max-w-none">
                {!! Str::of($project->body)->markdown() !!}
            </article>
        @endif

        <div class="flex flex-wrap gap-3 pt-4">
            @if($project->pdf_url)
                <a href="{{ $project->pdf_url }}" target="_blank"
                   class="inline-flex items-center gap-2 rounded-lg px-4 py-2 ring-1 ring-neutral-200 hover:bg-neutral-50">
                    📄 PDF-versie
                </a>
            @endif

            @if($project->external_url)
                <a href="{{ $project->external_url }}" target="_blank"
                   class="inline-flex items-center gap-2 rounded-lg px-4 py-2 ring-1 ring-neutral-200 hover:bg-neutral-50">
                    🔗 Externe link
                </a>
            @endif
        </div>
    </section>
</x-site.layout>
