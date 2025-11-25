@props(['items' => [], 'title' => 'Dossiers', 'intro' => null])
<x-site.section-header
    eyebrow="Werking"
    icon="file-text"
    title="Dossiers"
    subtitle="Een selectie van onze visieteksten en nota’s."
/>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 gap-6">
        @foreach($items as $item)
            <x-site.doc-card
                :href="$item['href']"
                :img="$item['img']"
                :imgAlt="($item['imgAlt'] ?? '')"
                :title="$item['title']"
                :excerpt="($item['excerpt'] ?? null)"
            />
        @endforeach
    </div>
</section>
