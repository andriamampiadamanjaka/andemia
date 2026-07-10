<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title_fr' => 'Madagascar en douceur : choisir la bonne saison pour voyager',
                'title_en' => 'Madagascar with ease: choosing the right travel season',
                'slug' => 'madagascar-bonne-saison-voyager',
                'excerpt_fr' => 'Un guide fictif pour comprendre les ambiances, lumieres et rythmes de voyage selon les saisons.',
                'excerpt_en' => 'A fictional guide to understand the moods, light and travel rhythms across the seasons.',
                'body_fr' => "Madagascar change de visage au fil de l annee. La saison seche donne souvent des routes plus simples, des lumieres franches et une belle lisibilite des paysages.\n\nPour un voyage haut de gamme, le choix de la saison influence surtout le rythme. Certains voyageurs preferent les longues journees claires, d autres recherchent la vegetation plus dense et les atmospheres intimes.\n\nChez Andemia, nous construisons le programme autour de ce que vous souhaitez ressentir: photographie, repos, exploration ou celebration.",
                'body_en' => "Madagascar changes personality throughout the year. The dry season often brings easier roads, clean light and landscapes that feel beautifully readable.\n\nFor a high-end journey, seasonality mostly shapes the rhythm. Some travelers prefer long clear days, while others seek denser vegetation and more intimate atmospheres.\n\nAt Andemia, the itinerary is designed around what you want to feel: photography, rest, exploration or celebration.",
                'category_fr' => 'Conseils voyage',
                'category_en' => 'Travel notes',
                'image_path' => '/images/landscape-poster.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'title_fr' => 'Pourquoi le Grand Sud fascine les voyageurs exigeants',
                'title_en' => 'Why the Great South fascinates discerning travelers',
                'slug' => 'grand-sud-voyageurs-exigeants',
                'excerpt_fr' => 'Entre pistes, canyons, silence et ciel immense, le Grand Sud impose un rythme rare.',
                'excerpt_en' => 'Between tracks, canyons, silence and immense skies, the Great South sets a rare rhythm.',
                'body_fr' => "Le Grand Sud a une elegance brute. Les distances sont franches, les paysages sont ouverts et chaque etape donne le sentiment de traverser un monde a part.\n\nCe territoire demande une logistique precise: vehicules adaptes, hebergements choisis, temps de pause et accompagnement local fiable.\n\nUn voyage reussi dans le Sud ne cherche pas a tout remplir. Il laisse de la place a la lumiere, aux rencontres et a la sensation d espace.",
                'body_en' => "The Great South has a raw elegance. Distances are honest, landscapes are open, and every stage feels like crossing a world of its own.\n\nThis territory requires precise logistics: suitable vehicles, selected accommodations, breathing time and reliable local support.\n\nA successful southern journey does not try to fill everything. It leaves room for light, encounters and the feeling of space.",
                'category_fr' => 'Inspiration',
                'category_en' => 'Inspiration',
                'image_path' => '/images/landscape-poster.svg',
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'title_fr' => 'Voyage prive : ce que change une logistique premium',
                'title_en' => 'Private travel: what premium logistics really changes',
                'slug' => 'voyage-prive-logistique-premium',
                'excerpt_fr' => 'Vols domestiques, transferts prives et rythme sur mesure transforment la maniere de decouvrir Madagascar.',
                'excerpt_en' => 'Domestic flights, private transfers and tailor-made pacing transform how Madagascar is experienced.',
                'body_fr' => "Le luxe dans un voyage n est pas seulement une question d hotel. Il se trouve aussi dans la fluidite: attendre moins, mieux choisir ses horaires et garder de l energie pour les moments qui comptent.\n\nUne logistique premium permet de relier des regions eloignees sans perdre le caractere immersif du voyage.\n\nLe resultat est simple: plus de confort, plus de precision, et une experience qui reste personnelle.",
                'body_en' => "Luxury in travel is not only about hotels. It also lives in fluidity: waiting less, choosing better timings and saving energy for the moments that matter.\n\nPremium logistics make it possible to connect remote regions without losing the immersive character of the journey.\n\nThe result is simple: more comfort, more precision, and an experience that remains personal.",
                'category_fr' => 'Prestige',
                'category_en' => 'Prestige',
                'image_path' => '/images/landscape-poster.jpg',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}
