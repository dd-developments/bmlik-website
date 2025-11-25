<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Spatie\ImageOptimizer\OptimizerChainFactory;
use Throwable;

class ScanSfeerbeelden extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sfeerbeelden:scan {--optimize : Optimize images if possible}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan sfeerbeelden-folder, (optioneel) optimize en schrijf manifest.json';

    /**
     * Execute the console command.
     */

    public function handle(): int
    {
        $disk  = config('sfeerbeelden.disk');
        $dir   = trim(config('sfeerbeelden.folder'), '/');
        $exts  = collect(config('sfeerbeelden.extensions'))->map(fn($e)=>strtolower($e))->all();
        $manifestPath = config('sfeerbeelden.manifest');

        $files = collect(Storage::disk($disk)->files($dir))
            ->filter(fn($p) => in_array(strtolower(pathinfo($p, PATHINFO_EXTENSION)), $exts))
            ->values();

        if ($files->isEmpty()) {
            $this->warn("Geen bestanden gevonden in {$disk}:{$dir}");
        }

        $items = [];

        foreach ($files as $path) {
            $abs = Storage::disk($disk)->path($path);

            if ($this->option('optimize')) {
                try {
                    if (class_exists(OptimizerChainFactory::class)) {
                        OptimizerChainFactory::create()->optimize($abs);
                    }
                } catch (Throwable $e) {
                    $this->warn("Optimalisatie mislukt voor {$path}: {$e->getMessage()}");
                }
            }

            // lichtgewicht metadata
            $size = @filesize($abs) ?: null;
            [$w, $h] = @getimagesize($abs) ?: [null, null];

            $items[] = [
                'path' => $path,
                'url'  => Storage::disk($disk)->url($path),
                'bytes'=> $size,
                'w'    => $w,
                'h'    => $h,
                'mtime'=> @filemtime($abs) ?: null,
            ];
        }

        $payload = [
            'generated_at' => now()->toIso8601String(),
            'disk'         => $disk,
            'folder'       => $dir,
            'count'        => count($items),
            'items'        => $items,
        ];

        Storage::disk($disk)->put($manifestPath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $this->info("Manifest geschreven: {$disk}:{$manifestPath} ({$payload['count']} items)");

        return self::SUCCESS;
    }
}
