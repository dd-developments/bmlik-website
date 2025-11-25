@props(['project'])

<a href="{{ route('projects.show', $project) }}"
   class="group bg-white rounded-xl shadow-sm ring-1 ring-neutral-100 hover:shadow-md transition overflow-hidden flex flex-col">

    @if($project->cover_image)
        <img src="{{ asset('images/projecten/' . $project->cover_image) }}"
             alt="{{ $project->title }}"
             class="h-48 w-full object-cover">
    @endif

    <div class="p-5 flex flex-col gap-2">
        <h3 class="text-lg font-semibold text-neutral-900 group-hover:text-bmlik-red">
            {{ $project->title }}
        </h3>

        @if($project->excerpt)
            <p class="text-sm text-neutral-600 line-clamp-3">
                {{ $project->excerpt }}
            </p>
        @endif

        <span class="mt-2 inline-flex items-center gap-1 text-bmlik-red text-sm font-medium">
            Lees meer →
        </span>
    </div>
</a>
