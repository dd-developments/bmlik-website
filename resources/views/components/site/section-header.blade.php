@props([
    'title',
    'subtitle' => null,
    'section'  => null,
    'eyebrow'  => null,
    'align'    => 'left',      // 'left' | 'center'
    'icon'     => null,
    'fullBleed' => true,
    'bgClass'   => null,
    'bg'        => 'var(--brand-red)',

    // ─────────────────────────────────────────────────────────────
    // CTA’s in header (STANDAARD AAN op alle pagina’s)
    // ─────────────────────────────────────────────────────────────
    'ctas' => true,

    // urls (defaults)
    'ctaDonateUrl'   => '/steun-ons',
    'ctaHallUrl'     => '/grote-zaal',
    'ctaTrainingUrl' => '/werking/vormingen',

    // images (defaults)
    'ctaDonateImg'   => 'images/Ontwerp_donate.png',
    'ctaHallImg'     => 'images/Reserveer de zaal.png',
    'ctaTrainingImg' => 'images/Vorming aanvragen.png',
])

@php
    /*
    |----------------------------------------------------------------------
    | ALIGNMENT
    |----------------------------------------------------------------------
    */
    $align = $align ?? 'left';
    $isCenter    = $align === 'center';
    $alignClass  = $isCenter ? 'text-center' : 'text-left';
    $wrapClass   = $isCenter ? 'justify-center' : '';
    $mx          = $isCenter ? 'mx-auto' : '';

    /*
    |----------------------------------------------------------------------
    | EYEBROW / SECTION TEXT
    |----------------------------------------------------------------------
    */
    $eyebrowText = $eyebrow ?? $section ?? null;

    /*
    |----------------------------------------------------------------------
    | ICON DETECTIE
    |----------------------------------------------------------------------
    */
    $key = strtolower(trim($icon ?? ($section ?? $title)));

    $iconMap = [
        'home'             => 'home',

        'over ons'         => 'info',
        'visie'            => 'target',
        'missie'           => 'target',
        'medewerkers'      => 'users',
        'raad van bestuur' => 'gavel',
        'bestuur'          => 'gavel',

        'werking'          => 'users-group',
        'dossier'          => 'file-stack',
        'themawerking'     => 'layers',
        'programma'        => 'calendar',

        'vrijwilliger'     => 'hand-heart',
        'vrijwilligerswerk'=> 'hand-heart',

        'nieuwsbrieven'    => 'mail',
        'nieuwsbrief'      => 'mail',

        'steun'            => 'heart-coins',
        'steun ons'        => 'heart-coins',

        'project'          => 'folder',
        'projecten'        => 'folder',

        'grote zaal'       => 'building',
        'vergaderzaal'     => 'building',
        'zolder'           => 'building',
        'kantoren'         => 'building',
        'kantoor'          => 'building',
        'te huur'          => 'building',

        'contact'          => 'phone',

        'privacy'          => 'shield',
        'verklaring'       => 'shield',
        'privacyverklaring'=> 'shield',

        // NIEUWS / POSTS
        'nieuws'           => 'newspaper',
        'news'             => 'newspaper',
        'post'             => 'newspaper',
        'posts'            => 'newspaper',
        'updates'          => 'newspaper',
        'nieuws & updates' => 'newspaper',
    ];

    $iconName = 'bookmark';
    foreach ($iconMap as $needle => $mapped) {
        if (str_contains($key, $needle)) {
            $iconName = $mapped;
            break;
        }
    }

    /*
    |----------------------------------------------------------------------
    | COLORS
    |----------------------------------------------------------------------
    */
    $bgStyle    = $bgClass ? '' : "background-color: {$bg};";
    $textOnBg   = 'text-white';
    $mutedOnBg  = 'text-white/80';
    $ringOnBg   = 'ring-white/20';
@endphp

@if($fullBleed)
    <div class="{{ $bgClass ?? '' }}" style="{{ $bgStyle }}">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <header class="{{ $alignClass }}">

                {{-- ICON + EYEBROW --}}
                <div class="flex items-center gap-3 {{ $wrapClass }} mb-5">

                    {{-- ICON --}}
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 {{ $ringOnBg }} ring-1">
                        <svg viewBox="0 0 24 24"
                             class="h-5 w-5 {{ $textOnBg }}"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">

                            @switch($iconName)
                                @case('home')
                                    <path d="M3 10.5 12 3l9 7.5V21H4v-10z"/>
                                    @break

                                @case('info')
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 10v6M12 7h.01"/>
                                    @break

                                @case('target')
                                    <circle cx="12" cy="12" r="9"/>
                                    <circle cx="12" cy="12" r="4"/>
                                    <path d="M12 3v3M21 12h-3M12 21v-3M3 12h3"/>
                                    @break

                                @case('users')
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 1 1 0 7.75"/>
                                    @break

                                @case('users-group')
                                    <circle cx="8" cy="7" r="3"/>
                                    <circle cx="16" cy="7" r="3"/>
                                    <path d="M2 21v-2a6 6 0 0 1 12 0v2"/>
                                    <path d="M14 21v-2a6 6 0 0 1 8 0v2"/>
                                    @break

                                @case('file-stack')
                                    <path d="M3 7h18l-9 5z"/>
                                    <path d="M3 12h18l-9 5z"/>
                                    <path d="M3 17h18"/>
                                    @break

                                @case('layers')
                                    <path d="M12 2l9 5-9 5-9-5z"/>
                                    <path d="M3 12l9 5 9-5"/>
                                    <path d="M3 17l9 5 9-5"/>
                                    @break

                                @case('calendar')
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <path d="M16 2v4M8 2v4M3 10h18"/>
                                    @break

                                @case('hand-heart')
                                    <path d="M12 21s-6-4.35-8.5-7.5A5 5 0 0 1 11 6l1 1 1-1a5 5 0 0 1 7.5 7.5C18 16.65 12 21 12 21z"/>
                                    <path d="M3 14h4l2 3 3-6 2 4h7"/>
                                    @break

                                @case('mail')
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                    @break

                                @case('heart-coins')
                                    <path d="M12 21s-6-4.35-8.5-7.5A5 5 0 0 1 11 6l1 1 1-1a5 5 0 0 1 7.5 7.5C18 16.65 12 21 12 21z"/>
                                    <path d="M7 14h6a3 3 0 1 0 0-6H9a3 3 0 1 0 0 6h6"/>
                                    @break

                                @case('folder')
                                    <path d="M3 7h6l2 2h10v10a2 2 0 0 1-2 2H3z"/>
                                    @break

                                @case('newspaper')
                                    <path d="M4 6h14a2 2 0 0 1 2 2v9a3 3 0 0 1-3 3H6a2 2 0 0 1-2-2V6z"/>
                                    <path d="M4 6V4a2 2 0 0 1 2-2h12v4"/>
                                    <path d="M8 10h8M8 14h8M8 18h5"/>
                                    <path d="M6 10h.01M6 14h.01M6 18h.01"/>
                                    @break

                                @case('building')
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <path d="M7 7h2M7 11h2M7 15h2M11 7h2M11 11h2M11 15h2M15 7h2M15 11h2M15 15h2"/>
                                    @break

                                @case('phone')
                                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 19a19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.45 2.1L8.1 9.6a16 16 0 0 0 6.3 6.3l1.1-1.1a2 2 0 0 1 2.1-.45c.9.3 1.8.5 2.7.6A2 2 0 0 1 22 16.9z"/>
                                    @break

                                @case('shield')
                                    <path d="M12 2 4 5v6c0 5 3.4 9.7 8 11c4.6-1.3 8-6 8-11V5z"/>
                                    @break

                                @default
                                    <path d="M5 3h14a2 2 0 0 1 2 2v16l-9-4-9 4V5a2 2 0 0 1 2-2z"/>
                            @endswitch
                        </svg>
                    </span>

                    {{-- EYEBROW --}}
                    @if($eyebrowText)
                        <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium {{ $textOnBg }} {{ $ringOnBg }} ring-1">
                            {{ $eyebrowText }}
                        </span>
                    @endif

                    <span class="h-px flex-1 bg-white/25 {{ $isCenter ? 'hidden sm:block' : '' }}"></span>
                </div>

                {{-- TITLE --}}
                <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight {{ $textOnBg }} leading-tight max-w-4xl {{ $mx }}">
                    {{ $title }}
                </h1>

                {{-- SUBTITLE --}}
                @if($subtitle)
                    <p class="mt-3 text-sm sm:text-base {{ $mutedOnBg }} leading-relaxed max-w-3xl {{ $mx }}">
                        {{ $subtitle }}
                    </p>
                @endif

                {{-- CTA’S IN HEADER --}}
                @if($ctas)
                    <section class="mt-10">
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-8">
                            {{-- Vorming --}}
                            <a href="{{ url($ctaTrainingUrl) }}"
                               class="group relative overflow-hidden rounded-xl ring-2 ring-brand-200 shadow-sm
                      hover:shadow-md transition w-48 h-24 flex-shrink-0 flex items-center justify-center">
                                <img
                                    src="{{ asset($ctaTrainingImg) }}"
                                    alt="Vorming aanvragen"
                                    class="absolute inset-0 w-full h-full object-cover"
                                >
                                <div class="absolute inset-0 bg-brand-900/75 group-hover:bg-brand-900/70 transition"></div>
                            </a>

                            {{-- Donate badge --}}
                            <a href="{{ url($ctaDonateUrl) }}"
                               class="group relative w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden
                      ring-4 ring-brand-200 shadow-sm transition
                      hover:scale-[1.03] hover:shadow-md"
                               aria-label="Steun ons">
                                <img
                                    src="{{ asset($ctaDonateImg) }}"
                                    alt="Steun ons"
                                    class="absolute inset-0 w-full h-full object-cover"
                                >
                                <div class="absolute inset-0 bg-brand-900/70"></div>
                            </a>

                            {{-- Grote zaal --}}
                            <a href="{{ url($ctaHallUrl) }}"
                               class="group relative overflow-hidden rounded-xl ring-2 ring-brand-200 shadow-sm
                      hover:shadow-md transition w-48 h-24 flex-shrink-0 flex items-center justify-center">
                                <img
                                    src="{{ asset($ctaHallImg) }}"
                                    alt="Zaal huren"
                                    class="absolute inset-0 w-full h-full object-contain"
                                >
                                <div class="absolute inset-0 bg-brand-900/75 group-hover:bg-brand-900/70 transition"></div>
                            </a>



                        </div>
                    </section>
                @endif


            </header>

        </div>
    </div>
@else
    <header class="{{ $alignClass }} mb-10">
        <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight text-neutral-900 leading-tight">
            {{ $title }}
        </h1>

        @if($subtitle)
            <p class="mt-3 text-sm sm:text-base text-neutral-700 leading-relaxed max-w-3xl">
                {{ $subtitle }}
            </p>
        @endif
    </header>
@endif
