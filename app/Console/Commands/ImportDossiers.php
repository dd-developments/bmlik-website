<?php

namespace App\Console\Commands;

use App\Models\Dossier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportDossiers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dossiers:import {--download : Download assets en bewaar lokaal} {--force : Overschrijf bestaande lokale bestanden}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Upsert dossiers uit config en (optioneel) download PDF/thumb naar public storage.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $items = config('dossiers.items', []);
        if (empty($items)) {
            $this->warn('Geen items gevonden in config/dossiers.php');
            return self::SUCCESS;
        }

        $disk = Storage::disk('public');
        $download = (bool)$this->option('download');
        $force = (bool)$this->option('force');

        foreach ($items as $i => $row) {
            $title = trim($row['title'] ?? '');
            if ($title === '') { $this->error("[$i] ontbrekende title"); continue; }

            $slug  = Str::slug($title);
            $pdfUrl   = $row['pdf']   ?? null;
            $thumbUrl = $row['thumb'] ?? null;

            $pdfPath   = $pdfUrl;   // default: laat externe URL staan
            $thumbPath = $thumbUrl;

            if ($download) {
                if ($pdfUrl) {
                    $pdfPath = $this->downloadToPublic($pdfUrl, "dossiers/{$slug}/{$slug}", ['pdf'], $disk, $force);
                }
                if ($thumbUrl) {
                    $thumbPath = $this->downloadToPublic($thumbUrl, "dossiers/{$slug}/thumb", ['png','jpg','jpeg','webp'], $disk, $force);
                }
            }

            /** @var Dossier $model */
            $model = Dossier::updateOrCreate(
                ['slug' => $slug],
                [
                    'title'        => $title,
                    'pdf_path'     => $pdfPath,
                    'thumb_path'   => $thumbPath,
                    'excerpt'      => $row['excerpt'] ?? null,
                    'source'       => $row['source'] ?? null,
                    'published_at' => $row['published_at'] ?? null,
                ]
            );

            $this->info(sprintf('✔ %s (%s)', $model->title, $download ? 'gelokaliseerd' : 'extern'));
        }

        $this->line('');
        $this->info('Klaar.');
        $this->comment('Tip: public link check → ' . url('/storage'));
        return self::SUCCESS;
    }

    /**
     * Download een remote bestand naar public disk en retourneer de publiek toegankelijke URL (Storage::url()).
     *
     * @param string $url
     * @param string $basePath  pad zonder extensie
     * @param array<string> $allowedExt
     */
    protected function downloadToPublic(string $url, string $basePath, array $allowedExt, $disk, bool $force): ?string
    {
        try {
            $response = Http::timeout(60)->withHeaders([
                'User-Agent' => 'BMLIK-DossierImporter/1.0',
            ])->get($url);

            if (!$response->ok()) {
                $this->warn("… download mislukt ($url) [HTTP {$response->status()}]");
                return $url; // fallback: externe URL behouden
            }

            $bytes = $response->body();
            $contentType = strtolower($response->header('Content-Type') ?? '');

            // Extensie bepalen
            $ext = $this->guessExtension($url, $contentType, $allowedExt);
            if (!$ext) {
                $this->warn("… onbekende extensie voor $url (Content-Type: $contentType)");
                $ext = $allowedExt[0];
            }

            $path = "{$basePath}.{$ext}";
            if ($disk->exists($path) && !$force) {
                // Reuse existing
            } else {
                $disk->put($path, $bytes);
            }

            return Storage::url($path);
        } catch (Throwable $e) {
            $this->warn("… exception bij downloaden ($url): ".$e->getMessage());
            return $url;
        }
    }

    /**
     * Bepaal best passende extensie (url path > content-type > whitelist).
     *
     * @param array<string> $allowed
     */
    protected function guessExtension(string $url, string $contentType, array $allowed): ?string
    {
        $fromUrl = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
        if ($fromUrl && in_array($fromUrl, $allowed, true)) return $fromUrl;

        $map = [
            'application/pdf' => 'pdf',
            'image/jpeg'      => 'jpg',
            'image/jpg'       => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
        ];
        if (isset($map[$contentType]) && in_array($map[$contentType], $allowed, true)) {
            return $map[$contentType];
        }
        return null;
    }
}
