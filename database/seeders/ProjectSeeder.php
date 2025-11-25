<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $title = 'De Tafel van Ada';

        Project::updateOrCreate(
            ['slug' => 'tafel-van-ada'],
            [
                'title' => $title,
                'excerpt' => 'Participatieve methodiek rond positieve gezondheid met zes kooksessies, gericht op gezinnen met een laag inkomen en kinderen.',
                'body' => <<<MD
‘De Tafel van Ada’ is een participatieve methodiek rond **positieve gezondheid** gericht op gezinnen met een laag inkomen en kinderen.
Via zes kooksessies bereiden deelnemers samen gezonde en betaalbare maaltijden en gaan ze in gesprek over gezondheid — persoonlijk én maatschappelijk.

### De link met positieve gezondheid
We werken toe naar een ruimer bewustzijn van gezondheid. Voeding is de inrijpoort: *Wat is voor jou en je kind een betaalbare, gezonde maaltijd?*

### Maatschappelijke meerwaarde
De methodiek versterkt gezinnen, stimuleert participatie en creëert verbinding tussen deelnemers, organisaties en beleidsmakers.

### Doelgroep
Gezinnen met kinderen in een kwetsbare maatschappelijke situatie, met aandacht voor deelnemers met een migratieachtergrond.
MD,
                'cover_image' => 'images/projects/tafel-van-ada.jpg', // zet het bestand hier of in /storage
                'pdf_url' => 'https://www.bmlik.be/_files/ugd/9de0b7_28c75e5acdf640f1a50712c157b93b17.pdf',
                'external_url' => null,
                'status' => 1,
                'published_at' => now(),
            ]
        );
    }
}
