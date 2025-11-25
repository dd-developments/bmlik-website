<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            [
                'title'       => 'Algemeen',
                'description' => 'Nieuws en updates van BMLIK',
            ],
            [
                'title'       => 'Activiteiten',
                'description' => 'Aankondigingen van activiteiten',
            ],
            [
                'title'       => 'Vormingen',
                'description' => 'Berichten rond vorming en workshops',
            ],
        ];

        foreach ($cats as $c) {
            Category::firstOrCreate(
                ['slug' => Str::slug($c['title'])],
                [
                    'title' => $c['title'],
                    'description' => $c['description'] ?? null,
                    'parent_id' => null,
                ]
            );
        }
    }
}

