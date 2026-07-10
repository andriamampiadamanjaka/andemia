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
        heroEyebrow: 'Classic Madagascar',
        heroTitle: 'Madagascar classique',
        heroText: 'Une decouverte essentielle de Madagascar, avec ses incontournables et ses tresors naturels les plus emblematiques.',
        overviewEyebrow: 'Circuit classique',
        overviewTitle: 'Un premier voyage complet pour comprendre la richesse de Madagascar',
        featureTitle: 'Les essentiels avec une execution premium',
        featureText: 'Le Madagascar classique relie les paysages incontournables, les parcs majeurs, les rencontres locales et les etapes confortables dans un rythme fluide.',
        featureCards: [
            ['Incontournables', 'Un parcours pense pour voir les sites qui racontent le mieux Madagascar lors d un premier voyage.'],
            ['Confort et fluidite', 'Transferts, guides, hebergements et timing sont ajustes pour limiter la fatigue inutile.'],
            ['Extensions faciles', 'Ajoutez plage, aventure, photographie ou sejour premium selon vos envies de fin de voyage.'],
        ],
        signatureEyebrow: 'Nos circuits classiques',
        signatureTitle: 'Des itineraires essentiels, adaptes a votre rythme',
        season: 'Saison',
        detailsOpen: 'Voir les details',
        close: 'Fermer',
        highlights: 'Temps forts',
        itinerary: 'Itineraire',
        bookingTitle: 'Comment reserver votre circuit classique',
        bookingSteps: [
            ['01. Dates et duree', 'Indiquez votre periode de voyage, votre duree ideale et le nombre de participants.'],
            ['02. Niveau de confort', 'Nous ajustons les hotels, les transports et les activites selon vos attentes.'],
            ['03. Programme final', 'Vous recevez un itineraire detaille avec les etapes, inclusions et tarifs.'],
            ['04. Depart prepare', 'Apres confirmation, nous envoyons les informations pratiques avant votre arrivee.'],
        ],
        sections: [
            {
                id: 'highlands',
                label: 'Hautes Terres',
                title: 'Antananarivo, Antsirabe et terres centrales',
                intro: 'La porte d entree culturelle du pays, entre collines, artisanat, villages et premieres rencontres.',
                packs: [
                    {
                        id: 'tana-antsirabe',
                        title: 'Route des Hautes Terres',
                        meta: ['Culture', 'Route panoramique', 'Artisanat'],
                        season: 'Toute l annee',
                        theme: 'Culture',
                        subtitle: 'Une introduction douce a Madagascar par ses villes historiques, ses paysages de riziere et ses artisans.',
                        description: 'Ce debut de circuit pose le rythme avec Antananarivo, les collines centrales, Antsirabe et les ateliers locaux qui racontent le quotidien malgache.',
                        highlights: ['Antananarivo historique', 'Paysages de riziere', 'Ateliers artisanaux a Antsirabe'],
                        itinerary: ['Arrivee a Antananarivo', 'Route vers Antsirabe', 'Visites artisanales', 'Continuation vers le Sud'],
                    },
                    {
                        id: 'ambositra',
                        title: 'Ambositra et savoir-faire',
                        meta: ['Bois sculpte', 'Rencontre', 'Tradition'],
                        season: 'Toute l annee',
                        theme: 'Local',
                        subtitle: 'Une etape humaine autour des traditions artisanales et des paysages des Hautes Terres.',
                        description: 'Ambositra permet d approfondir la dimension culturelle du voyage avec des artisans, des maisons traditionnelles et une atmosphere plus rurale.',
                        highlights: ['Sculpture sur bois', 'Architecture traditionnelle', 'Halte entre centre et Sud'],
                        itinerary: ['Depart d Antsirabe', 'Visite d ateliers', 'Balade en ville', 'Route vers Fianarantsoa'],
                    },
                ],
            },
            {
                id: 'south',
                label: 'Sud',
                title: 'Parcs, canyons et route vers l ocean',
                intro: 'Le Sud classique concentre la nature, les grands espaces et la progression vers les plages de fin de circuit.',
                packs: [
                    {
                        id: 'ranomafana-isalo',
                        title: 'Ranomafana et Isalo',
                        meta: ['Parcs nationaux', 'Faune', 'Canyon'],
                        season: 'Avril a decembre',
                        theme: 'Nature',
                        subtitle: 'Deux parcs majeurs pour passer de la foret humide aux reliefs de gres du Sud.',
                        description: 'Ranomafana offre une immersion tropicale avec la faune endemique, tandis qu Isalo propose canyons, piscines naturelles et grands horizons.',
                        highlights: ['Foret de Ranomafana', 'Lemuriens et biodiversite', 'Coucher de soleil a Isalo'],
                        itinerary: ['Fianarantsoa et Ranomafana', 'Route vers Ambalavao', 'Parc national de l Isalo', 'Continuation vers Tulear'],
                    },
                    {
                        id: 'ifaty-extension',
                        title: 'Extension plage a Ifaty',
                        meta: ['Plage', 'Repos', 'Lagune'],
                        season: 'Avril a decembre',
                        theme: 'Detente',
                        subtitle: 'Une fin de circuit au bord du canal du Mozambique pour ralentir apres la route du Sud.',
                        description: 'Ifaty prolonge le circuit classique avec lagon, plage, reserve de baobabs et temps libre avant le retour vers Antananarivo.',
                        highlights: ['Lagune d Ifaty', 'Reserve Reniala', 'Repos en bord de mer'],
                        itinerary: ['Arrivee a Tulear', 'Sejour a Ifaty', 'Activites libres', 'Vol retour vers Antananarivo'],
                    },
                ],
            },
        ],
    },
    en: {
        heroEyebrow: 'Classic Madagascar',
        heroTitle: 'Classic Madagascar',
        heroText: 'An essential discovery of Madagascar, featuring its must-see places and most iconic natural treasures.',
        overviewEyebrow: 'Classic circuit',
        overviewTitle: 'A complete first journey to understand Madagascar richness',
        featureTitle: 'The essentials with premium execution',
        featureText: 'Classic Madagascar connects must-see landscapes, major parks, local encounters and comfortable stages at a smooth pace.',
        featureCards: [
            ['Must-see places', 'A route designed to show the sites that best tell Madagascar story on a first journey.'],
            ['Comfort and flow', 'Transfers, guides, stays and timing are adjusted to reduce unnecessary fatigue.'],
            ['Easy extensions', 'Add beach, adventure, photography or a premium stay depending on your end-of-trip wishes.'],
        ],
        signatureEyebrow: 'Our classic circuits',
        signatureTitle: 'Essential itineraries adapted to your pace',
        season: 'Season',
        detailsOpen: 'View details',
        close: 'Close',
        highlights: 'Highlights',
        itinerary: 'Itinerary',
        bookingTitle: 'How to book your classic circuit',
        bookingSteps: [
            ['01. Dates and duration', 'Share your travel period, ideal duration and number of participants.'],
            ['02. Comfort level', 'We adjust hotels, transport and activities according to your expectations.'],
            ['03. Final program', 'You receive a detailed itinerary with stages, inclusions and rates.'],
            ['04. Prepared departure', 'After confirmation, we send practical information before your arrival.'],
        ],
        sections: [
            {
                id: 'highlands',
                label: 'Highlands',
                title: 'Antananarivo, Antsirabe and central lands',
                intro: 'The cultural gateway to the country, between hills, craft, villages and first encounters.',
                packs: [
                    {
                        id: 'tana-antsirabe',
                        title: 'Highlands route',
                        meta: ['Culture', 'Scenic road', 'Craft'],
                        season: 'Year-round',
                        theme: 'Culture',
                        subtitle: 'A gentle introduction to Madagascar through historic cities, rice field landscapes and artisans.',
                        description: 'This beginning sets the rhythm with Antananarivo, the central hills, Antsirabe and local workshops that tell everyday Malagasy life.',
                        highlights: ['Historic Antananarivo', 'Rice field landscapes', 'Craft workshops in Antsirabe'],
                        itinerary: ['Arrival in Antananarivo', 'Route to Antsirabe', 'Craft visits', 'Continue south'],
                    },
                    {
                        id: 'ambositra',
                        title: 'Ambositra and know-how',
                        meta: ['Wood carving', 'Encounter', 'Tradition'],
                        season: 'Year-round',
                        theme: 'Local',
                        subtitle: 'A human stage around craft traditions and Highland landscapes.',
                        description: 'Ambositra deepens the cultural dimension of the trip with artisans, traditional houses and a more rural atmosphere.',
                        highlights: ['Wood carving', 'Traditional architecture', 'Stop between center and south'],
                        itinerary: ['Departure from Antsirabe', 'Workshop visit', 'Town walk', 'Road to Fianarantsoa'],
                    },
                ],
            },
            {
                id: 'south',
                label: 'South',
                title: 'Parks, canyons and road to the ocean',
                intro: 'The classic South brings together nature, wide open spaces and the progression toward end-of-trip beaches.',
                packs: [
                    {
                        id: 'ranomafana-isalo',
                        title: 'Ranomafana and Isalo',
                        meta: ['National parks', 'Wildlife', 'Canyon'],
                        season: 'April to December',
                        theme: 'Nature',
                        subtitle: 'Two major parks to move from humid forest to southern sandstone reliefs.',
                        description: 'Ranomafana offers tropical immersion with endemic wildlife, while Isalo brings canyons, natural pools and wide horizons.',
                        highlights: ['Ranomafana rainforest', 'Lemurs and biodiversity', 'Sunset in Isalo'],
                        itinerary: ['Fianarantsoa and Ranomafana', 'Route to Ambalavao', 'Isalo National Park', 'Continue to Tulear'],
                    },
                    {
                        id: 'ifaty-extension',
                        title: 'Beach extension in Ifaty',
                        meta: ['Beach', 'Rest', 'Lagoon'],
                        season: 'April to December',
                        theme: 'Relaxation',
                        subtitle: 'An end of circuit by the Mozambique Channel to slow down after the southern road.',
                        description: 'Ifaty extends the classic circuit with lagoon, beach, baobab reserve and free time before returning to Antananarivo.',
                        highlights: ['Ifaty lagoon', 'Reniala reserve', 'Beachfront rest'],
                        itinerary: ['Arrival in Tulear', 'Stay in Ifaty', 'Free activities', 'Return flight to Antananarivo'],
                    },
                ],
            },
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
            mediaUrl: pack.media_url,
            mediaType: pack.media_type,
        })),
    }))
);

const content = computed(() => ({
    ...copy.value,
    sections: dynamicSections.value.length ? dynamicSections.value : copy.value.sections,
}));
</script>

<template>
    <TravelShowcasePage :page="page" :content="content" />
</template>
