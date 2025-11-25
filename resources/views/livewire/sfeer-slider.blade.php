<div
    x-data="{
        i: 0, n: {{ count($slides) }},
        t: null, intervalMs: {{ (int)($intervalMs ?? 5000) }},
        start(){ if(this.n>1 && !this.t){ this.t=setInterval(()=>this.next(), this.intervalMs) } },
        stop(){ if(this.t){ clearInterval(this.t); this.t=null } },
        next(){ this.i=(this.i+1)%this.n }, prev(){ this.i=(this.i-1+this.n)%this.n }, go(k){ this.i=k%this.n },
    }"
    x-init="start()"
    @mouseenter="stop()" @mouseleave="start()"
    class="relative w-full overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-100 shadow-sm"
>
    <div class="relative h-[260px] sm:h-[360px] md:h-[460px]">
        @foreach($slides as $idx => $src)
            <img
                src="{{ $src }}"
                alt="Sfeerbeeld {{ $idx+1 }}"
                loading="{{ $idx ? 'lazy' : 'eager' }}"
                decoding="async"
                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-500 {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}"
                :class="i === {{ $idx }} ? 'opacity-100' : 'opacity-0'"
            >
        @endforeach
    </div>

    @if(count($slides) > 1)
        <button @click="prev()" class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-3 py-2 shadow ring-1 ring-neutral-200 hover:bg-white">‹</button>
        <button @click="next()" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-3 py-2 shadow ring-1 ring-neutral-200 hover:bg-white">›</button>
        <div class="absolute bottom-3 left-0 right-0 flex items-center justify-center gap-1.5">
            @foreach($slides as $idx => $_)
                <button @click="go({{ $idx }})" class="h-1.5 w-4 rounded-full transition-all" :class="i==={{ $idx }} ? 'bg-white' : 'bg-white/50'"></button>
            @endforeach
        </div>
    @endif
</div>
