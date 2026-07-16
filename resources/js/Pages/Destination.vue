<script setup>
import { computed } from 'vue';
import TravelShowcasePage from '@/Components/TravelShowcasePage.vue';
import { choose, locale } from '@/i18n';

const props = defineProps({
    page: {
        type: Object,
        default: null,
    },
    showcaseSections: {
        type: Array,
        default: () => [],
    },
});

const copy = choose({
    fr: {
        heroEyebrow: 'Destination',
        heroTitle: 'Destination',
        heroText: 'Decouvrez les plus beaux lieux de Madagascar, entre paysages marquants, plages paradisiaques et experiences culturelles uniques.',
        overviewEyebrow: 'Madagascar autrement',
        overviewTitle: 'Des paysages puissants, des rencontres rares et des itineraires construits avec precision',
        featureTitle: 'Explorer Madagascar avec Andemia',
        featureText: 'Chaque destination est pensee comme une experience complete, avec une logistique fluide, des guides locaux et une selection de lieux qui revelent la diversite de l ile.',
        featureCards: [
            ['Nature spectaculaire', 'Baobabs, tsingy, forets tropicales, lagons et terres rouges composent des voyages tres contrastes.'],
            ['Rencontres locales', 'Des experiences humaines construites avec respect autour des savoir-faire et des cultures malgaches.'],
            ['Rythme sur mesure', 'Chaque parcours peut etre adapte selon vos envies, votre temps et votre niveau de confort attendu.'],
        ],
        signatureEyebrow: 'Nos inspirations',
        signatureTitle: 'Choisissez votre facon de decouvrir Madagascar',
        season: 'Saison',
        detailsOpen: 'Voir les details',
        close: 'Fermer',
        highlights: 'Temps forts',
        itinerary: 'Itineraire',
        bookingTitle: 'Comment organiser votre destination',
        mapTitle: 'Carte de Madagascar',
        mapSubtitle: 'Repérez chaque expérience sur l’île',
        mapDescription: 'Chaque point correspond à un pack disponible sur cette page.',
        mapLabel: 'destinations',
        locationLabel: 'Emplacement',
        openInGoogleMaps: 'Voir sur Google Maps',
        mainMapQuery: 'Madagascar',
        bookingSteps: [
            ['01. Choix des envies', 'Partagez vos dates, vos regions preferees et le type d ambiance souhaite.'],
            ['02. Construction du parcours', 'Nous assemblons les etapes, les transferts et les experiences selon votre rythme.'],
            ['03. Proposition detaillee', 'Vous recevez un programme clair avec hebergements, inclusions et budget.'],
            ['04. Confirmation', 'La reservation est confirmee apres validation du programme et versement de l acompte.'],
        ],
        sections: [
            {
                id: 'north',
                label: 'Nord',
                title: 'Nord de Madagascar',
                intro: 'Une region ideale pour combiner plages, archipels, nature tropicale et experiences marines.',
                packs: [
                    {
                        id: 'nosy-be',
                        title: 'Nosy Be et archipels',
                        meta: ['Plage', 'Mer', 'Luxe insulaire'],
                        season: 'Avril a decembre',
                        theme: 'Ocean',
                        subtitle: 'Une immersion douce entre iles parfumees, eaux turquoise et lodges confidentiels.',
                        description: 'Nosy Be ouvre la porte a des journees en mer, des plages preservees, des couchers de soleil intenses et des experiences nautiques organisees avec soin.',
                        location: 'Nosy Be, Madagascar',
                        highlights: ['Excursions vers Nosy Iranja ou Nosy Komba', 'Snorkeling et sorties privees en bateau', 'Hebergements premium en bord de mer'],
                        itinerary: ['Arrivee a Nosy Be', 'Journee d exploration marine', 'Ile et rencontre locale', 'Temps libre puis depart'],
                    },
                    {
                        id: 'diego',
                        title: 'Diego Suarez et baie du Nord',
                        meta: ['Nature', 'Baies', 'Aventure'],
                        season: 'Mai a novembre',
                        theme: 'Grand Nord',
                        subtitle: 'Un voyage entre baies spectaculaires, montagnes, vents marins et paysages mineralises.',
                        description: 'Diego Suarez seduit par son relief, ses plages sauvages, ses eaux profondes et son acces aux parcs du Nord pour un itineraire plus actif.',
                        location: 'Diego Suarez, Madagascar',
                        highlights: ['Baie de Diego Suarez', 'Montagne d Ambre', 'Mer d Emeraude'],
                        itinerary: ['Arrivee a Diego', 'Exploration de la baie', 'Parc national', 'Route panoramique et depart'],
                    },
                ],
            },
            {
                id: 'west',
                label: 'Ouest',
                title: 'Ouest et grands paysages',
                intro: 'L Ouest concentre les baobabs, les reliefs calcaires et les pistes mythiques de Madagascar.',
                packs: [
                    {
                        id: 'baobabs',
                        title: 'Allee des Baobabs',
                        meta: ['Iconique', 'Photographie', 'Coucher de soleil'],
                        season: 'Avril a novembre',
                        theme: 'Signature',
                        subtitle: 'Un passage incontournable pour vivre l une des images les plus fortes de Madagascar.',
                        description: 'L Allee des Baobabs se decouvre au bon moment, avec une organisation precise pour profiter de la lumiere, des villages voisins et des paysages de Menabe.',
                        location: 'Avenue des Baobabs, Morondava, Madagascar',
                        highlights: ['Coucher de soleil sur les baobabs', 'Paysages du Menabe', 'Extensions possibles vers Kirindy'],
                        itinerary: ['Arrivee a Morondava', 'Allee des Baobabs', 'Reserve de Kirindy en option', 'Retour ou extension'],
                    },
                    {
                        id: 'tsingy',
                        title: 'Tsingy de Bemaraha',
                        meta: ['UNESCO', 'Aventure', 'Mineral'],
                        season: 'Mai a novembre',
                        theme: 'Exploration',
                        subtitle: 'Une experience intense dans un labyrinthe de pierre classe au patrimoine mondial.',
                        description: 'Les Tsingy demandent une vraie preparation logistique, mais recompensent les voyageurs avec des panoramas, des ponts suspendus et une nature unique.',
                        location: 'Tsingy de Bemaraha, Madagascar',
                        highlights: ['Grands Tsingy', 'Pirogue sur la Manambolo', 'Pistes et villages de l Ouest'],
                        itinerary: ['Route vers Bekopaka', 'Gorges de la Manambolo', 'Grands Tsingy', 'Retour vers Morondava'],
                    },
                ],
            },
        ],
        mapMarkers: [
            { id: 'nosy-be-map', sectionId: 'north', packId: 'nosy-be', label: 'Nosy Be', description: 'Plages, îles et eau turquoise', tag: 'Nord', x: 76, y: 30 },
            { id: 'diego-map', sectionId: 'north', packId: 'diego', label: 'Diego Suarez', description: 'Baies, montagnes et grand nord', tag: 'Nord', x: 70, y: 20 },
            { id: 'baobabs-map', sectionId: 'west', packId: 'baobabs', label: 'Baobabs', description: 'Coucher de soleil et paysages emblématiques', tag: 'Ouest', x: 28, y: 58 },
            { id: 'tsingy-map', sectionId: 'west', packId: 'tsingy', label: 'Tsingy', description: 'Aventure minérale et patrimoine', tag: 'Ouest', x: 30, y: 72 },
        ],
    },
    en: {
        heroEyebrow: 'Destination',
        heroTitle: 'Destination',
        heroText: 'Discover Madagascar most beautiful places, from striking landscapes and paradise beaches to unique cultural experiences.',
        overviewEyebrow: 'Madagascar differently',
        overviewTitle: 'Powerful landscapes, rare encounters and carefully crafted routes',
        featureTitle: 'Explore Madagascar with Andemia',
        featureText: 'Each destination is designed as a complete experience, with smooth logistics, local guides and a selection of places that reveal the island diversity.',
        featureCards: [
            ['Spectacular nature', 'Baobabs, tsingy, rainforests, lagoons and red lands create highly contrasted journeys.'],
            ['Local encounters', 'Human experiences built respectfully around Malagasy know-how and cultures.'],
            ['Tailored rhythm', 'Each route can be adapted to your interests, timing and expected comfort level.'],
        ],
        signatureEyebrow: 'Our inspirations',
        signatureTitle: 'Choose your way to discover Madagascar',
        season: 'Season',
        detailsOpen: 'View details',
        close: 'Close',
        highlights: 'Highlights',
        itinerary: 'Itinerary',
        bookingTitle: 'How to organize your destination',
        mapTitle: 'Madagascar map',
        mapSubtitle: 'Locate each experience on the island',
        mapDescription: 'Each point corresponds to a pack available on this page.',
        mapLabel: 'destinations',
        locationLabel: 'Location',
        openInGoogleMaps: 'View on Google Maps',
        mainMapQuery: 'Madagascar',
        bookingSteps: [
            ['01. Share your wishes', 'Send your dates, preferred regions and the atmosphere you want.'],
            ['02. Route design', 'We assemble stages, transfers and experiences around your pace.'],
            ['03. Detailed proposal', 'You receive a clear program with accommodations, inclusions and budget.'],
            ['04. Confirmation', 'The journey is confirmed after program approval and deposit payment.'],
        ],
        sections: [
            {
                id: 'north',
                label: 'North',
                title: 'Northern Madagascar',
                intro: 'An ideal region to combine beaches, archipelagos, tropical nature and marine experiences.',
                packs: [
                    {
                        id: 'nosy-be',
                        title: 'Nosy Be and archipelagos',
                        meta: ['Beach', 'Ocean', 'Island luxury'],
                        season: 'April to December',
                        theme: 'Ocean',
                        subtitle: 'A gentle immersion between scented islands, turquoise water and confidential lodges.',
                        description: 'Nosy Be opens the door to days at sea, preserved beaches, intense sunsets and carefully organized nautical experiences.',
                        location: 'Nosy Be, Madagascar',
                        highlights: ['Excursions to Nosy Iranja or Nosy Komba', 'Snorkeling and private boat trips', 'Premium beachfront stays'],
                        itinerary: ['Arrival in Nosy Be', 'Marine exploration day', 'Island and local encounter', 'Free time then departure'],
                    },
                    {
                        id: 'diego',
                        title: 'Diego Suarez and the northern bay',
                        meta: ['Nature', 'Bays', 'Adventure'],
                        season: 'May to November',
                        theme: 'Great North',
                        subtitle: 'A journey through spectacular bays, mountains, sea winds and mineral landscapes.',
                        description: 'Diego Suarez charms with its relief, wild beaches, deep waters and access to northern parks for a more active itinerary.',
                        location: 'Diego Suarez, Madagascar',
                        highlights: ['Diego Suarez bay', 'Amber Mountain', 'Emerald Sea'],
                        itinerary: ['Arrival in Diego', 'Bay exploration', 'National park', 'Scenic route and departure'],
                    },
                ],
            },
            {
                id: 'west',
                label: 'West',
                title: 'Western Madagascar and grand landscapes',
                intro: 'The West concentrates baobabs, limestone reliefs and Madagascar mythical tracks.',
                packs: [
                    {
                        id: 'baobabs',
                        title: 'Avenue of the Baobabs',
                        meta: ['Iconic', 'Photography', 'Sunset'],
                        season: 'April to November',
                        theme: 'Signature',
                        subtitle: 'An essential passage to experience one of Madagascar strongest images.',
                        description: 'The Avenue of the Baobabs is best discovered at the right time, with precise organization for light, nearby villages and Menabe landscapes.',
                        location: 'Avenue of the Baobabs, Morondava, Madagascar',
                        highlights: ['Sunset over the baobabs', 'Menabe landscapes', 'Possible extensions to Kirindy'],
                        itinerary: ['Arrival in Morondava', 'Avenue of the Baobabs', 'Optional Kirindy reserve', 'Return or extension'],
                    },
                    {
                        id: 'tsingy',
                        title: 'Tsingy de Bemaraha',
                        meta: ['UNESCO', 'Adventure', 'Mineral'],
                        season: 'May to November',
                        theme: 'Exploration',
                        subtitle: 'An intense experience in a stone labyrinth listed as World Heritage.',
                        description: 'The Tsingy require real logistical preparation, but reward travelers with panoramas, suspended bridges and unique nature.',
                        location: 'Tsingy de Bemaraha, Madagascar',
                        highlights: ['Great Tsingy', 'Manambolo canoe ride', 'Western tracks and villages'],
                        itinerary: ['Route to Bekopaka', 'Manambolo gorges', 'Great Tsingy', 'Return to Morondava'],
                    },
                ],
            },
        ],
        mapMarkers: [
            { id: 'nosy-be-map', sectionId: 'north', packId: 'nosy-be', label: 'Nosy Be', description: 'Beaches, islands and turquoise water', tag: 'North', x: 76, y: 30 },
            { id: 'diego-map', sectionId: 'north', packId: 'diego', label: 'Diego Suarez', description: 'Bays, mountains and great north', tag: 'North', x: 70, y: 20 },
            { id: 'baobabs-map', sectionId: 'west', packId: 'baobabs', label: 'Baobabs', description: 'Sunset and iconic landscapes', tag: 'West', x: 28, y: 58 },
            { id: 'tsingy-map', sectionId: 'west', packId: 'tsingy', label: 'Tsingy', description: 'Mineral adventure and heritage', tag: 'West', x: 30, y: 72 },
        ],
    },
});

const localized = (value) => value?.[locale.value] ?? value?.fr ?? value?.en ?? '';

const dynamicSections = computed(() =>
    props.showcaseSections.map((section) => ({
        id: String(section.id),
        label: localized({ fr: section.label_fr, en: section.label_en }),
        title: localized({ fr: section.title_fr, en: section.title_en }),
        intro: localized({ fr: section.intro_fr, en: section.intro_en }),
        packs: (section.packs || []).map((pack) => ({
            id: String(pack.id),
            title: localized({ fr: pack.title_fr, en: pack.title_en }),
            meta: [
                localized({ fr: pack.price_fr, en: pack.price_en }),
                localized({ fr: pack.duration_fr, en: pack.duration_en }),
                localized({ fr: pack.group_size_fr, en: pack.group_size_en }),
            ],
            season: localized({ fr: pack.season_fr, en: pack.season_en }),
            theme: localized({ fr: pack.theme_fr, en: pack.theme_en }),
            subtitle: localized({ fr: pack.subtitle_fr, en: pack.subtitle_en }),
            description: localized({ fr: pack.description_fr, en: pack.description_en }),
            highlights: pack[`highlights_${locale.value}`] ?? pack.highlights_fr ?? [],
            itinerary: pack[`itinerary_${locale.value}`] ?? pack.itinerary_fr ?? [],
            location: localized({ fr: pack.location_fr, en: pack.location_en }) || pack.location || '',
            mediaUrl: pack.media_url,
            mediaType: pack.media_type,
        })),
    }))
);

const content = computed(() => ({
    ...copy.value,
    sections: dynamicSections.value.length ? dynamicSections.value : copy.value.sections,
    mapMarkers: copy.value.mapMarkers || [],
}));
</script>

<template>
    <TravelShowcasePage :page="page" :content="content" :show-maps="true" />
</template>
