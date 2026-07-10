<?php

namespace Database\Seeders;

use App\Models\TravelShowcasePack;
use App\Models\TravelShowcaseSection;
use Illuminate\Database\Seeder;

class TravelShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->sections() as $sectionData) {
            $packs = $sectionData['packs'];
            unset($sectionData['packs']);

            $section = TravelShowcaseSection::query()->updateOrCreate(
                [
                    'page_key' => $sectionData['page_key'],
                    'label_fr' => $sectionData['label_fr'],
                ],
                $sectionData
            );

            foreach ($packs as $packData) {
                $packData['travel_showcase_section_id'] = $section->id;

                TravelShowcasePack::query()->updateOrCreate(
                    [
                        'travel_showcase_section_id' => $section->id,
                        'title_fr' => $packData['title_fr'],
                    ],
                    $packData
                );
            }
        }
    }

    private function sections(): array
    {
        return [
            [
                'page_key' => 'destination',
                'label_fr' => 'Nord',
                'label_en' => 'North',
                'title_fr' => 'Nord de Madagascar',
                'title_en' => 'Northern Madagascar',
                'intro_fr' => 'Une region ideale pour combiner plages, archipels, nature tropicale et experiences marines.',
                'intro_en' => 'An ideal region to combine beaches, archipelagos, tropical nature and marine experiences.',
                'sort_order' => 1,
                'is_active' => true,
                'packs' => [
                    [
                        'title_fr' => 'Nosy Be et archipels',
                        'title_en' => 'Nosy Be and archipelagos',
                        'price_fr' => 'Plage',
                        'price_en' => 'Beach',
                        'duration_fr' => 'Mer',
                        'duration_en' => 'Ocean',
                        'group_size_fr' => 'Luxe insulaire',
                        'group_size_en' => 'Island luxury',
                        'season_fr' => 'Avril a decembre',
                        'season_en' => 'April to December',
                        'theme_fr' => 'Ocean',
                        'theme_en' => 'Ocean',
                        'subtitle_fr' => 'Une immersion douce entre iles parfumees, eaux turquoise et lodges confidentiels.',
                        'subtitle_en' => 'A gentle immersion between scented islands, turquoise water and confidential lodges.',
                        'description_fr' => 'Nosy Be ouvre la porte a des journees en mer, des plages preservees, des couchers de soleil intenses et des experiences nautiques organisees avec soin.',
                        'description_en' => 'Nosy Be opens the door to days at sea, preserved beaches, intense sunsets and carefully organized nautical experiences.',
                        'highlights_fr' => ['Excursions vers Nosy Iranja ou Nosy Komba', 'Snorkeling et sorties privees en bateau', 'Hebergements premium en bord de mer'],
                        'highlights_en' => ['Excursions to Nosy Iranja or Nosy Komba', 'Snorkeling and private boat trips', 'Premium beachfront stays'],
                        'itinerary_fr' => ['Arrivee a Nosy Be', 'Journee d exploration marine', 'Ile et rencontre locale', 'Temps libre puis depart'],
                        'itinerary_en' => ['Arrival in Nosy Be', 'Marine exploration day', 'Island and local encounter', 'Free time then departure'],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'title_fr' => 'Diego Suarez et baie du Nord',
                        'title_en' => 'Diego Suarez and the northern bay',
                        'price_fr' => 'Nature',
                        'price_en' => 'Nature',
                        'duration_fr' => 'Baies',
                        'duration_en' => 'Bays',
                        'group_size_fr' => 'Aventure',
                        'group_size_en' => 'Adventure',
                        'season_fr' => 'Mai a novembre',
                        'season_en' => 'May to November',
                        'theme_fr' => 'Grand Nord',
                        'theme_en' => 'Great North',
                        'subtitle_fr' => 'Un voyage entre baies spectaculaires, montagnes, vents marins et paysages mineralises.',
                        'subtitle_en' => 'A journey through spectacular bays, mountains, sea winds and mineral landscapes.',
                        'description_fr' => 'Diego Suarez seduit par son relief, ses plages sauvages, ses eaux profondes et son acces aux parcs du Nord pour un itineraire plus actif.',
                        'description_en' => 'Diego Suarez charms with its relief, wild beaches, deep waters and access to northern parks for a more active itinerary.',
                        'highlights_fr' => ['Baie de Diego Suarez', 'Montagne d Ambre', 'Mer d Emeraude'],
                        'highlights_en' => ['Diego Suarez bay', 'Amber Mountain', 'Emerald Sea'],
                        'itinerary_fr' => ['Arrivee a Diego', 'Exploration de la baie', 'Parc national', 'Route panoramique et depart'],
                        'itinerary_en' => ['Arrival in Diego', 'Bay exploration', 'National park', 'Scenic route and departure'],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'page_key' => 'classic-madagascar',
                'label_fr' => 'Hautes Terres',
                'label_en' => 'Highlands',
                'title_fr' => 'Antananarivo, Antsirabe et terres centrales',
                'title_en' => 'Antananarivo, Antsirabe and central lands',
                'intro_fr' => 'La porte d entree culturelle du pays, entre collines, artisanat, villages et premieres rencontres.',
                'intro_en' => 'The cultural gateway to the country, between hills, craft, villages and first encounters.',
                'sort_order' => 1,
                'is_active' => true,
                'packs' => [
                    [
                        'title_fr' => 'Route des Hautes Terres',
                        'title_en' => 'Highlands route',
                        'price_fr' => 'Culture',
                        'price_en' => 'Culture',
                        'duration_fr' => 'Route panoramique',
                        'duration_en' => 'Scenic road',
                        'group_size_fr' => 'Artisanat',
                        'group_size_en' => 'Craft',
                        'season_fr' => 'Toute l annee',
                        'season_en' => 'Year-round',
                        'theme_fr' => 'Culture',
                        'theme_en' => 'Culture',
                        'subtitle_fr' => 'Une introduction douce a Madagascar par ses villes historiques, ses paysages de riziere et ses artisans.',
                        'subtitle_en' => 'A gentle introduction to Madagascar through historic cities, rice field landscapes and artisans.',
                        'description_fr' => 'Ce debut de circuit pose le rythme avec Antananarivo, les collines centrales, Antsirabe et les ateliers locaux qui racontent le quotidien malgache.',
                        'description_en' => 'This beginning sets the rhythm with Antananarivo, the central hills, Antsirabe and local workshops that tell everyday Malagasy life.',
                        'highlights_fr' => ['Antananarivo historique', 'Paysages de riziere', 'Ateliers artisanaux a Antsirabe'],
                        'highlights_en' => ['Historic Antananarivo', 'Rice field landscapes', 'Craft workshops in Antsirabe'],
                        'itinerary_fr' => ['Arrivee a Antananarivo', 'Route vers Antsirabe', 'Visites artisanales', 'Continuation vers le Sud'],
                        'itinerary_en' => ['Arrival in Antananarivo', 'Route to Antsirabe', 'Craft visits', 'Continue south'],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'page_key' => 'destination',
                'label_fr' => 'Ouest',
                'label_en' => 'West',
                'title_fr' => 'Ouest et grands paysages',
                'title_en' => 'Western Madagascar and grand landscapes',
                'intro_fr' => 'L Ouest concentre les baobabs, les reliefs calcaires et les pistes mythiques de Madagascar.',
                'intro_en' => 'The West concentrates baobabs, limestone reliefs and Madagascar mythical tracks.',
                'sort_order' => 2,
                'is_active' => true,
                'packs' => [
                    [
                        'title_fr' => 'Allee des Baobabs',
                        'title_en' => 'Avenue of the Baobabs',
                        'price_fr' => 'Iconique',
                        'price_en' => 'Iconic',
                        'duration_fr' => 'Photographie',
                        'duration_en' => 'Photography',
                        'group_size_fr' => 'Coucher de soleil',
                        'group_size_en' => 'Sunset',
                        'season_fr' => 'Avril a novembre',
                        'season_en' => 'April to November',
                        'theme_fr' => 'Signature',
                        'theme_en' => 'Signature',
                        'subtitle_fr' => 'Un passage incontournable pour vivre l une des images les plus fortes de Madagascar.',
                        'subtitle_en' => 'An essential passage to experience one of Madagascar strongest images.',
                        'description_fr' => 'L Allee des Baobabs se decouvre au bon moment, avec une organisation precise pour profiter de la lumiere, des villages voisins et des paysages de Menabe.',
                        'description_en' => 'The Avenue of the Baobabs is best discovered at the right time, with precise organization for light, nearby villages and Menabe landscapes.',
                        'highlights_fr' => ['Coucher de soleil sur les baobabs', 'Paysages du Menabe', 'Extensions possibles vers Kirindy'],
                        'highlights_en' => ['Sunset over the baobabs', 'Menabe landscapes', 'Possible extensions to Kirindy'],
                        'itinerary_fr' => ['Arrivee a Morondava', 'Allee des Baobabs', 'Reserve de Kirindy en option', 'Retour ou extension'],
                        'itinerary_en' => ['Arrival in Morondava', 'Avenue of the Baobabs', 'Optional Kirindy reserve', 'Return or extension'],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'title_fr' => 'Tsingy de Bemaraha',
                        'title_en' => 'Tsingy de Bemaraha',
                        'price_fr' => 'UNESCO',
                        'price_en' => 'UNESCO',
                        'duration_fr' => 'Aventure',
                        'duration_en' => 'Adventure',
                        'group_size_fr' => 'Mineral',
                        'group_size_en' => 'Mineral',
                        'season_fr' => 'Mai a novembre',
                        'season_en' => 'May to November',
                        'theme_fr' => 'Exploration',
                        'theme_en' => 'Exploration',
                        'subtitle_fr' => 'Une experience intense dans un labyrinthe de pierre classe au patrimoine mondial.',
                        'subtitle_en' => 'An intense experience in a stone labyrinth listed as World Heritage.',
                        'description_fr' => 'Les Tsingy demandent une vraie preparation logistique, mais recompensent les voyageurs avec des panoramas, des ponts suspendus et une nature unique.',
                        'description_en' => 'The Tsingy require real logistical preparation, but reward travelers with panoramas, suspended bridges and unique nature.',
                        'highlights_fr' => ['Grands Tsingy', 'Pirogue sur la Manambolo', 'Pistes et villages de l Ouest'],
                        'highlights_en' => ['Great Tsingy', 'Manambolo canoe ride', 'Western tracks and villages'],
                        'itinerary_fr' => ['Route vers Bekopaka', 'Gorges de la Manambolo', 'Grands Tsingy', 'Retour vers Morondava'],
                        'itinerary_en' => ['Route to Bekopaka', 'Manambolo gorges', 'Great Tsingy', 'Return to Morondava'],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'page_key' => 'classic-madagascar',
                'label_fr' => 'Sud',
                'label_en' => 'South',
                'title_fr' => 'Parcs, canyons et route vers l ocean',
                'title_en' => 'Parks, canyons and road to the ocean',
                'intro_fr' => 'Le Sud classique concentre la nature, les grands espaces et la progression vers les plages de fin de circuit.',
                'intro_en' => 'The classic South brings together nature, wide open spaces and the progression toward end-of-trip beaches.',
                'sort_order' => 2,
                'is_active' => true,
                'packs' => [
                    [
                        'title_fr' => 'Ranomafana et Isalo',
                        'title_en' => 'Ranomafana and Isalo',
                        'price_fr' => 'Parcs nationaux',
                        'price_en' => 'National parks',
                        'duration_fr' => 'Faune',
                        'duration_en' => 'Wildlife',
                        'group_size_fr' => 'Canyon',
                        'group_size_en' => 'Canyon',
                        'season_fr' => 'Avril a decembre',
                        'season_en' => 'April to December',
                        'theme_fr' => 'Nature',
                        'theme_en' => 'Nature',
                        'subtitle_fr' => 'Deux parcs majeurs pour passer de la foret humide aux reliefs de gres du Sud.',
                        'subtitle_en' => 'Two major parks to move from humid forest to southern sandstone reliefs.',
                        'description_fr' => 'Ranomafana offre une immersion tropicale avec la faune endemique, tandis qu Isalo propose canyons, piscines naturelles et grands horizons.',
                        'description_en' => 'Ranomafana offers tropical immersion with endemic wildlife, while Isalo brings canyons, natural pools and wide horizons.',
                        'highlights_fr' => ['Foret de Ranomafana', 'Lemuriens et biodiversite', 'Coucher de soleil a Isalo'],
                        'highlights_en' => ['Ranomafana rainforest', 'Lemurs and biodiversity', 'Sunset in Isalo'],
                        'itinerary_fr' => ['Fianarantsoa et Ranomafana', 'Route vers Ambalavao', 'Parc national de l Isalo', 'Continuation vers Tulear'],
                        'itinerary_en' => ['Fianarantsoa and Ranomafana', 'Route to Ambalavao', 'Isalo National Park', 'Continue to Tulear'],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'title_fr' => 'Extension plage a Ifaty',
                        'title_en' => 'Beach extension in Ifaty',
                        'price_fr' => 'Plage',
                        'price_en' => 'Beach',
                        'duration_fr' => 'Repos',
                        'duration_en' => 'Rest',
                        'group_size_fr' => 'Lagune',
                        'group_size_en' => 'Lagoon',
                        'season_fr' => 'Avril a decembre',
                        'season_en' => 'April to December',
                        'theme_fr' => 'Detente',
                        'theme_en' => 'Relaxation',
                        'subtitle_fr' => 'Une fin de circuit au bord du canal du Mozambique pour ralentir apres la route du Sud.',
                        'subtitle_en' => 'An end of circuit by the Mozambique Channel to slow down after the southern road.',
                        'description_fr' => 'Ifaty prolonge le circuit classique avec lagon, plage, reserve de baobabs et temps libre avant le retour vers Antananarivo.',
                        'description_en' => 'Ifaty extends the classic circuit with lagoon, beach, baobab reserve and free time before returning to Antananarivo.',
                        'highlights_fr' => ['Lagune d Ifaty', 'Reserve Reniala', 'Repos en bord de mer'],
                        'highlights_en' => ['Ifaty lagoon', 'Reniala reserve', 'Beachfront rest'],
                        'itinerary_fr' => ['Arrivee a Tulear', 'Sejour a Ifaty', 'Activites libres', 'Vol retour vers Antananarivo'],
                        'itinerary_en' => ['Arrival in Tulear', 'Stay in Ifaty', 'Free activities', 'Return flight to Antananarivo'],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
        ];
    }
}
