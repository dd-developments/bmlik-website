@props([
    'url' => url()->current(),
    'title' => config('app.name'),
    'compact' => false, // optioneel: kleinere variant
])

@php
    $shareUrl = is_string($url) ? $url : (string) $url;
    $encodedUrl = urlencode($shareUrl);
    $encodedTitle = urlencode($title);

    $facebook = "https://www.facebook.com/sharer/sharer.php?u={$encodedUrl}";
    $twitter  = "https://twitter.com/intent/tweet?url={$encodedUrl}&text={$encodedTitle}";
    $linkedin = "https://www.linkedin.com/sharing/share-offsite/?url={$encodedUrl}";
@endphp

<div
    {{ $attributes->merge([
        'class' =>
            'flex flex-wrap items-center gap-2 ' .
            ($compact ? 'text-xs' : 'text-sm')
    ]) }}
>
    {{-- Facebook --}}
    <a href="{{ $facebook }}"
       target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-2 rounded-xl px-3 py-2 bg-white ring-1 ring-brand-200 text-brand-900 hover:bg-brand-50 transition"
       aria-label="Deel via Facebook">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19 19" class="h-4 w-4" fill="currentColor" aria-hidden="true">
            <path d="M8.089 17v-6.793H5.789V7.422h2.3V5.083A3.08 3.08 0 0 1 11.169 2h2.404v2.507h-1.72a.98.98 0 0 0-.98.98v1.935h2.656l-.367 2.785h-2.289V17H8.089z"/>
        </svg>
        <span class="font-medium">Facebook</span>
    </a>

    {{-- X / Twitter --}}
    <a href="{{ $twitter }}"
       target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-2 rounded-xl px-3 py-2 bg-white ring-1 ring-brand-200 text-brand-900 hover:bg-brand-50 transition"
       aria-label="Deel via X">
        <svg viewBox="0 0 19 19" class="h-4 w-4" fill="currentColor" aria-hidden="true">
            <path d="M13.303 10.771 19.122 4h-1.379l-5.053 5.88L8.655 4H4l6.103 8.891L4 19.992h1.379l5.336-6.209 4.262 6.209h4.655l-6.33-9.221Zm-1.889 2.198-.618-.885L5.876 5.039h2.118l3.97 5.686.618.885 5.162 7.39h-2.118l-4.212-6.031Z"/>
        </svg>
        <span class="font-medium">X</span>
    </a>

    {{-- LinkedIn --}}
    <a href="{{ $linkedin }}"
       target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-2 rounded-xl px-3 py-2 bg-white ring-1 ring-brand-200 text-brand-900 hover:bg-brand-50 transition"
       aria-label="Deel via LinkedIn">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19 19" class="h-4 w-4" fill="currentColor" aria-hidden="true">
            <path d="M17 17h-3.106v-4.872c0-1.163-.021-2.656-1.615-2.656-1.618 0-1.865 1.266-1.865 2.573V17H7.306V6.981h2.982v1.368h.042c.414-.788 1.428-1.618 2.94-1.618C16.42 6.731 17 8.806 17 11.504V17zM3.803 5.611A1.803 1.803 0 1 1 3.803 2a1.803 1.803 0 0 1 0 3.611zM2.248 17V6.981h3.109V17H2.248z"/>
        </svg>
        <span class="font-medium">LinkedIn</span>
    </a>

    {{-- Copy link --}}
    <button
        type="button"
        class="inline-flex items-center gap-2 rounded-xl px-3 py-2 bg-white ring-1 ring-brand-200 text-brand-900 hover:bg-brand-50 transition"
        aria-label="Kopieer link"
        onclick="
            navigator.clipboard.writeText('{{ $shareUrl }}');
            this.dataset.copied = '1';
            this.querySelector('span').textContent = 'Gekopieerd!';
            setTimeout(() => { this.dataset.copied='0'; this.querySelector('span').textContent='Kopieer link'; }, 1600);
        "
    >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19 19" class="h-4 w-4" fill="currentColor" aria-hidden="true">
            <path d="M10.6 11.762h3.611A2.255 2.255 0 0 0 16.466 9.507a2.255 2.255 0 0 0-2.255-2.254H10.6V5.845a.2.2 0 0 1 .2-.2h3.521A3.857 3.857 0 0 1 18.176 9.5a3.857 3.857 0 0 1-3.855 3.855H10.8a.2.2 0 0 1-.2-.2v-1.393Zm-2.2-4.509H4.82A2.255 2.255 0 0 0 2.566 9.507a2.255 2.255 0 0 0 2.254 2.255H8.4v1.396a.2.2 0 0 1-.2.2H4.608A3.858 3.858 0 0 1 .75 9.5a3.858 3.858 0 0 1 3.858-3.858H8.2a.2.2 0 0 1 .2.2v1.41Zm-1.734 1.447h5.6a.2.2 0 0 1 .2.2v1.25a.2.2 0 0 1-.2.2h-5.6a.2.2 0 0 1-.2-.2v-1.25a.2.2 0 0 1 .2-.2Z" transform="rotate(-45 9.463 9.5)"/>
        </svg>
        <span class="font-medium">Kopieer link</span>
    </button>

    {{-- Print --}}
    <button
        type="button"
        onclick="window.print()"
        class="inline-flex items-center gap-2 rounded-xl px-3 py-2 bg-white ring-1 ring-brand-200 text-brand-900 hover:bg-brand-50 transition"
        aria-label="Print deze post"
    >
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M18 9H19a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-2H5a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1h1V5a1 1 0 0 1 1-1h8.793a1 1 0 0 1 .707.293l1.707 1.707A1 1 0 0 1 18 6.207V9Zm-11 0V5h7v2.5a.5.5 0 0 0 .5.5H17v1H7Zm-1 8v-4h12v4h1v-7H5v7h1Zm11-10V6.414L15.586 5H15v2h2ZM17 20H7v-6h10v6Z"/>
        </svg>
        <span class="font-medium">Print</span>
    </button>
</div>
