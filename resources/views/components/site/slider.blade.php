@props([
    // Map RELATIEF aan /public (bv. 'images/werking' of 'images/grote-zaal')
    'dir',
    // Autoplay interval (ms)
    'interval' => 5000,
    // Hoogteklassen (vast = het veiligst)
    'height'   => 'h-[260px] sm:h-[360px] md:h-[460px]',
    // Willekeurige volgorde?
    'shuffle'  => false,
])

@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\File;

    $abs = public_path($dir);
    $ext = ['jpg','jpeg','png','webp','gif','bmp'];
    $imgs = [];

    if (File::exists($abs)) {
        foreach (File::files($abs) as $f) {
            $e = strtolower($f->getExtension());
            if (in_array($e, $ext, true)) {
                $imgs[] = asset(trim($dir, '/').'/'.$f->getFilename());
            }
        }
    }

    if ($shuffle && count($imgs) > 1) {
        shuffle($imgs);
    }

    $uid = 'slider_'.Str::uuid()->toString();
@endphp

<div id="{{ $uid }}"
     class="relative w-full overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-100 shadow-sm">
    <div class="relative {{ $height }}">
        @forelse($imgs as $i => $src)
            {{-- maak de 1ste server-side zichtbaar, zodat je altijd iets ziet zelfs zonder JS --}}
            <img
                src="{{ $src }}"
                alt="Sfeerbeeld {{ $i+1 }}"
                loading="{{ $i ? 'lazy' : 'eager' }}"
                decoding="async"
                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}"
                data-slide-index="{{ $i }}"
            >
        @empty
            <div class="absolute inset-0 grid place-items-center text-neutral-500">
                <p class="text-sm">Geen beelden gevonden in <code>/public/{{ $dir }}</code>.</p>
            </div>
        @endforelse
    </div>

    @if(count($imgs) > 1)
        {{-- Controls --}}
        <button type="button"
                class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-3 py-2 shadow ring-1 ring-neutral-200 hover:bg-white"
                data-action="prev">‹</button>
        <button type="button"
                class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-3 py-2 shadow ring-1 ring-neutral-200 hover:bg-white"
                data-action="next">›</button>

        {{-- Dots --}}
        <div class="absolute bottom-3 left-0 right-0 flex items-center justify-center gap-1.5" data-dots>
            @for($d=0; $d<count($imgs); $d++)
                <button type="button" class="h-1.5 w-4 rounded-full transition-all {{ $d===0 ? 'bg-white' : 'bg-white/50' }}"
                        data-dot="{{ $d }}"></button>
            @endfor
        </div>
    @endif
</div>

@if(count($imgs) > 1)
    <script>
        (() => {
            const root = document.getElementById(@json($uid));
            if (!root) return;

            const slides = [...root.querySelectorAll('img[data-slide-index]')];
            const dots   = [...root.querySelectorAll('[data-dot]')];
            const prev   = root.querySelector('[data-action="prev"]');
            const next   = root.querySelector('[data-action="next"]');

            let i = 0, t = null, interval = {{ (int) $interval }};

            const go = (k) => {
                slides[i].classList.remove('opacity-100');
                slides[i].classList.add('opacity-0');
                dots[i]?.classList.remove('bg-white');
                dots[i]?.classList.add('bg-white/50');

                i = (k + slides.length) % slides.length;

                slides[i].classList.add('opacity-100');
                slides[i].classList.remove('opacity-0');
                dots[i]?.classList.add('bg-white');
                dots[i]?.classList.remove('bg-white/50');
            };

            const start = () => { if (!t) t = setInterval(() => go(i+1), interval); };
            const stop  = () => { if (t) { clearInterval(t); t = null; } };

            next?.addEventListener('click', () => go(i+1));
            prev?.addEventListener('click', () => go(i-1));
            dots.forEach(d => d.addEventListener('click', () => go(parseInt(d.dataset.dot,10))));

            root.addEventListener('mouseenter', stop);
            root.addEventListener('mouseleave', start);

            // start autoplay; eerste slide is al zichtbaar server-side
            start();
        })();
    </script>
@endif
