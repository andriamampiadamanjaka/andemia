<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'key' => 'destination',
                'title_fr' => 'Destination',
                'title_en' => 'Destination',
                'text_fr' => 'Decouvrez les plus beaux lieux de Madagascar, entre paysages marquants, plages paradisiaques et experiences culturelles uniques.',
                'text_en' => 'Discover Madagascar most beautiful places, from striking landscapes and paradise beaches to unique cultural experiences.',
                'image_path' => '/images/landscape-poster.jpg',
                'is_published' => true,
            ],
            [
                'key' => 'classic-madagascar',
                'title_fr' => 'Madagascar classique',
                'title_en' => 'Classic Madagascar',
                'text_fr' => 'Une decouverte essentielle de Madagascar, avec ses incontournables et ses tresors naturels les plus emblematiques.',
                'text_en' => 'An essential discovery of Madagascar, featuring its must-see places and most iconic natural treasures.',
                'image_path' => '/images/landscape-poster.svg',
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            PageContent::query()->updateOrCreate(
                ['key' => $page['key']],
                $page
            );
        }
    }
}
