<?php

namespace Database\Seeders;

use App\Models\LuxuryJourneyPack;
use App\Models\LuxuryJourneySection;
use Illuminate\Database\Seeder;

class LuxuryJourneySeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'label_fr' => 'SECTION I',
                'label_en' => 'SECTION I',
                'title_fr' => 'Packs creatifs et thematiques speciaux',
                'title_en' => 'Creative and thematic special packs',
                'intro_fr' => 'Des experiences pensees pour des voyageurs en quete d un sejour sur mesure, elegant et immersif.',
                'intro_en' => 'Experiences designed for travelers seeking a tailor-made, elegant and immersive journey.',
                'sort_order' => 1,
                'packs' => [
                    [
                        'title_fr' => 'PACK PHOTOGRAPHE',
                        'title_en' => 'PHOTOGRAPHER PACK',
                        'price_fr' => 'A partir de 8 900 EUR',
                        'price_en' => 'From EUR 8,900',
                        'duration_fr' => '19 jours',
                        'duration_en' => '19 days',
                        'group_size_fr' => '2 a 6 personnes',
                        'group_size_en' => '2 to 6 guests',
                        'season_fr' => 'Avr-Nov',
                        'season_en' => 'Apr-Nov',
                        'theme_fr' => 'Photographie',
                        'theme_en' => 'Photography',
                        'subtitle_fr' => 'Huit destinations choisies pour leur valeur photographique exceptionnelle',
                        'subtitle_en' => 'Eight destinations selected for their exceptional photographic value',
                        'description_fr' => 'Un circuit long, pense pour la lumiere, les textures, la faune rare et les compositions impossibles ailleurs.',
                        'description_en' => 'A long circuit designed around light, textures, rare wildlife and compositions found nowhere else.',
                        'highlights_fr' => ['Allee des Baobabs au lever et au coucher du soleil', 'Tsingy de Bemaraha, Isalo, Ranomafana et Montagne d Ambre', 'Masoala et Nosy Be pour les paysages marins et forestiers'],
                        'highlights_en' => ['Avenue of the Baobabs at sunrise and sunset', 'Tsingy de Bemaraha, Isalo, Ranomafana and Amber Mountain', 'Masoala and Nosy Be for marine and forest landscapes'],
                        'itinerary_fr' => ['J1-3 - Antananarivo a Morondava', 'J4-6 - Tsingy de Bemaraha', 'J7-9 - Isalo', 'J10-12 - Ranomafana', 'J13-19 - Nord, Masoala et Nosy Be'],
                        'itinerary_en' => ['D1-3 - Antananarivo to Morondava', 'D4-6 - Tsingy de Bemaraha', 'D7-9 - Isalo', 'D10-12 - Ranomafana', 'D13-19 - North, Masoala and Nosy Be'],
                        'media_path' => '/images/landscape-poster.jpg',
                        'media_type' => 'image',
                        'sort_order' => 1,
                    ],
                ],
            ],
            [
                'label_fr' => 'SECTION II',
                'label_en' => 'SECTION II',
                'title_fr' => 'THE FASCINATING WORLD SERIE',
                'title_en' => 'THE FASCINATING WORLD SERIE',
                'intro_fr' => 'Une serie d itineraires immersifs melant luxe, nature, culture et moments de pause raffines.',
                'intro_en' => 'Immersive itineraries blending luxury, nature, culture and refined moments of pause.',
                'sort_order' => 2,
                'packs' => [
                    [
                        'title_fr' => 'PACK ANJAJAVY',
                        'title_en' => 'ANJAJAVY PACK',
                        'price_fr' => 'Sur devis',
                        'price_en' => 'On request',
                        'duration_fr' => '7 a 10 jours',
                        'duration_en' => '7 to 10 days',
                        'group_size_fr' => '2 a 8 personnes',
                        'group_size_en' => '2 to 8 guests',
                        'season_fr' => 'Toute l annee',
                        'season_en' => 'Year-round',
                        'theme_fr' => 'Luxe',
                        'theme_en' => 'Luxury',
                        'subtitle_fr' => 'Safari exclusif, luxe naturel et ile privee',
                        'subtitle_en' => 'Exclusive safari, natural luxury and private island feel',
                        'description_fr' => 'Un sejour haut de gamme pour les voyageurs recherchant exclusivite, confort et immersion dans un havre naturel rare.',
                        'description_en' => 'A high-end stay for travelers seeking exclusivity, comfort and immersion in one of Madagascar finest natural havens.',
                        'highlights_fr' => ['Hebergement premium au coeur de la baie', 'Activites nautiques et safaris prives', 'Vols domestiques et transferts premium'],
                        'highlights_en' => ['Premium accommodation by the bay', 'Water activities and private safaris', 'Domestic flights and premium transfers'],
                        'itinerary_fr' => ['Arrivee a Antananarivo', 'Vol vers le nord-ouest', 'Sejour a Anjajavy avec excursions privees', 'Retour vers Tana'],
                        'itinerary_en' => ['Arrival in Antananarivo', 'Flight to the northwest', 'Anjajavy stay with private excursions', 'Return to Tana'],
                        'media_path' => '/images/landscape-poster.svg',
                        'media_type' => 'image',
                        'sort_order' => 1,
                    ],
                    [
                        'title_fr' => 'PACK MIAVANA',
                        'title_en' => 'MIAVANA PACK',
                        'price_fr' => 'Sur devis',
                        'price_en' => 'On request',
                        'duration_fr' => '6 a 9 jours',
                        'duration_en' => '6 to 9 days',
                        'group_size_fr' => '2 a 8 personnes',
                        'group_size_en' => '2 to 8 guests',
                        'season_fr' => 'Toute l annee',
                        'season_en' => 'Year-round',
                        'theme_fr' => 'Luxe',
                        'theme_en' => 'Luxury',
                        'subtitle_fr' => 'Luxe cotier, privatisation et confort absolu',
                        'subtitle_en' => 'Coastal luxury, privacy and absolute comfort',
                        'description_fr' => 'Une experience raffinee entre plages preservees, hebergements elegants et services sur mesure.',
                        'description_en' => 'A refined experience between preserved beaches, elegant accommodations and tailor-made service.',
                        'highlights_fr' => ['Plages preservees et paysages maritimes', 'Villas privees', 'Transport premium'],
                        'highlights_en' => ['Preserved beaches and seascapes', 'Private villas', 'Premium transport'],
                        'itinerary_fr' => ['Arrivee a Nosy Be ou Sainte-Marie', 'Jours de detente et excursions marines', 'Depart avec services de transfert premium'],
                        'itinerary_en' => ['Arrival in Nosy Be or Sainte-Marie', 'Relaxation days and marine excursions', 'Departure with premium transfer services'],
                        'media_path' => '/images/landscape-poster.jpg',
                        'media_type' => 'image',
                        'sort_order' => 2,
                    ],
                ],
            ],
            [
                'label_fr' => 'SECTION III',
                'label_en' => 'SECTION III',
                'title_fr' => 'DESTINATIONS SIGNATURE ANDEMIA',
                'title_en' => 'ANDEMIA SIGNATURE DESTINATIONS',
                'intro_fr' => 'Des escapades revelant les plus beaux paysages et les lieux les plus marquants de Madagascar.',
                'intro_en' => 'Escapes revealing Madagascar most beautiful landscapes and memorable places.',
                'sort_order' => 3,
                'packs' => [
                    [
                        'title_fr' => 'PACK AVENTURE GRAND SUD',
                        'title_en' => 'GREAT SOUTH ADVENTURE PACK',
                        'price_fr' => 'A partir de 6 800 EUR',
                        'price_en' => 'From EUR 6,800',
                        'duration_fr' => '12 jours',
                        'duration_en' => '12 days',
                        'group_size_fr' => '4 a 8 personnes',
                        'group_size_en' => '4 to 8 guests',
                        'season_fr' => 'Toute l annee',
                        'season_en' => 'Year-round',
                        'theme_fr' => 'Aventure',
                        'theme_en' => 'Adventure',
                        'subtitle_fr' => 'Grandes formations, circuits de piste et immersion dans la nature',
                        'subtitle_en' => 'Grand formations, track routes and nature immersion',
                        'description_fr' => 'Un circuit intense pour explorer les paysages les plus contrastes de Madagascar avec un rythme actif et un cadre premium.',
                        'description_en' => 'An intense circuit exploring Madagascar most contrasted landscapes with an active rhythm and premium support.',
                        'highlights_fr' => ['Isalo, Anakao et routes de piste du sud', 'Escapades photographiques', 'Accompagnement local et logistique optimisee'],
                        'highlights_en' => ['Isalo, Anakao and southern track roads', 'Photographic escapes', 'Local guiding and optimized logistics'],
                        'itinerary_fr' => ['J1-3 - Antananarivo, Fianarantsoa et Isalo', 'J4-6 - Exploration du Sud', 'J7-10 - Anakao', 'J11-12 - Retour a Tana'],
                        'itinerary_en' => ['D1-3 - Antananarivo, Fianarantsoa and Isalo', 'D4-6 - Southern exploration', 'D7-10 - Anakao', 'D11-12 - Return to Tana'],
                        'media_path' => '/images/landscape-poster.svg',
                        'media_type' => 'image',
                        'sort_order' => 1,
                    ],
                ],
            ],
            [
                'label_fr' => 'SECTION IV',
                'label_en' => 'SECTION IV',
                'title_fr' => 'GRAND SUD CIRCUIT - LE CIRCUIT SIGNATURE ANDEMIA',
                'title_en' => 'GRAND SUD CIRCUIT - ANDEMIA SIGNATURE CIRCUIT',
                'intro_fr' => 'Un programme signature pour vivre le Grand Sud avec intensite, confort et caractere.',
                'intro_en' => 'A signature program to experience the Great South with intensity, comfort and character.',
                'sort_order' => 4,
                'packs' => [
                    [
                        'title_fr' => 'PACK EVENEMENT / HONEYMOON',
                        'title_en' => 'EVENT / HONEYMOON PACK',
                        'price_fr' => 'Sur devis',
                        'price_en' => 'On request',
                        'duration_fr' => '6 a 12 jours',
                        'duration_en' => '6 to 12 days',
                        'group_size_fr' => '2 a 6 personnes',
                        'group_size_en' => '2 to 6 guests',
                        'season_fr' => 'Toute l annee',
                        'season_en' => 'Year-round',
                        'theme_fr' => 'Honeymoon',
                        'theme_en' => 'Honeymoon',
                        'subtitle_fr' => 'Moments speciaux, intimite et romance',
                        'subtitle_en' => 'Special moments, intimacy and romance',
                        'description_fr' => 'Des sejours concus pour celebrer un mariage, un anniversaire ou une etape de vie avec discretion et beaute.',
                        'description_en' => 'Journeys created to celebrate a wedding, anniversary or life milestone with discretion and beauty.',
                        'highlights_fr' => ['Sejours romantiques et privatises', 'Hebergement haut de gamme', 'Organisation sur mesure'],
                        'highlights_en' => ['Romantic and privatized stays', 'High-end accommodation', 'Tailor-made organization'],
                        'itinerary_fr' => ['Preparation du programme', 'Sejour premium', 'Moments speciaux personnalises'],
                        'itinerary_en' => ['Program preparation', 'Premium stay', 'Personalized special moments'],
                        'media_path' => '/images/landscape-poster.svg',
                        'media_type' => 'image',
                        'sort_order' => 1,
                    ],
                ],
            ],
        ];

        foreach ($sections as $sectionData) {
            $packs = $sectionData['packs'];
            unset($sectionData['packs']);

            $section = LuxuryJourneySection::query()->updateOrCreate(
                ['title_en' => $sectionData['title_en']],
                $sectionData
            );

            foreach ($packs as $packData) {
                $packData['luxury_journey_section_id'] = $section->id;

                LuxuryJourneyPack::query()->updateOrCreate(
                    ['title_en' => $packData['title_en']],
                    $packData
                );
            }
        }
    }
}
