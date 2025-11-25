<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class SfeerSlider extends Component
{
    public string $folder = 'sfeerbeelden';
    public array $slides = [];
    public int $intervalMs = 5000; // auto-play



    public function mount(string $folder = 'sfeerbeelden', int $intervalMs = 5000): void
    {
        $this->intervalMs = $intervalMs;
        $this->folder = $folder ?? config('sfeerbeelden.folder');

        $disk = config('sfeerbeelden.disk');
        $paths = Storage::disk($disk)->files($this->folder);

        $this->slides = collect($paths)
            ->filter(fn($p) => preg_match('/\.(jpe?g|png|webp)$/i', $p))
            ->map(fn($p) => url(Storage::url($p)))   // <-- belangrijk
            ->values()
            ->all();

        $manifestPath = config('sfeerbeelden.manifest');

        if (Storage::disk($disk)->exists($manifestPath)) {
            $json = json_decode(Storage::disk($disk)->get($manifestPath), true);
            $this->slides = collect($json['items'] ?? [])
                ->map(fn($it) => $it['url'] ?? Storage::disk($disk)->url($it['path']))
                ->values()->all();
        }

        // Fallback indien manifest leeg/ontbreekt
        if (empty($this->slides)) {
            $exts = collect(config('sfeerbeelden.extensions'))->map(fn($e)=>strtolower($e))->all();
            $all  = Storage::disk($disk)->files($this->folder);
            $this->slides = collect($all)
                ->filter(fn($p) => in_array(strtolower(pathinfo($p, PATHINFO_EXTENSION)), $exts))
                ->map(fn($p) => Storage::disk($disk)->url($p))
                ->values()->all();
        }
    }

    public function render()
    {
        return view('livewire.sfeer-slider', ['intervalMs' => $this->intervalMs]);
    }
}
