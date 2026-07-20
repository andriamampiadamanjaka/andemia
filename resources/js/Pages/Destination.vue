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

import { sectionsByLocale } from '@/data/destinations';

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
        highlights: 'Points forts',
        itinerary: 'Itinéraire',
        bookingTitle: 'Comment organiser votre destination',
        mapTitle: 'Carte de Madagascar',
        mapSubtitle: 'Repérez chaque expérience sur l’île',
        mapDescription: 'Chaque point correspond à un pack disponible sur cette page.',
        mapLabel: 'destinations',
        locationLabel: 'Emplacement',
        openInGoogleMaps: 'Voir sur Google Maps',
        bookingSteps: [
            ["01. Partagez vos envies", "Envoyez vos dates, régions préférées et l'ambiance que vous souhaitez."],
            ['02. Conception du parcours', 'Nous assemblons étapes, transferts et expériences selon votre rythme.'],
            ['03. Proposition détaillée', 'Vous recevez un programme clair avec hébergements, inclusions et budget.'],
            ['04. Confirmation', 'Le voyage est confirmé après approbation du programme et versement d un acompte.'],
        ],
        sections: sectionsByLocale.fr.sections,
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
        sections: sectionsByLocale.en.sections,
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

    <section class="mx-auto max-w-6xl px-6 py-16">
        <div class="mb-8">
            <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">Destinations</p>
            <h2 class="text-3xl font-semibold text-brand-night">Toutes les régions et destinations</h2>
            <p class="mt-3 max-w-2xl text-brand-night/70">Explorez les régions de Madagascar et leurs destinations les plus emblématiques.</p>
        </div>

        <div class="space-y-12">
            <article v-for="section in content.sections" :key="section.id" class="rounded-3xl border border-brand-blue/10 bg-white p-8 shadow-sm">
                <div class="mb-6">
                    <p class="text-sm uppercase tracking-[0.28em] text-brand-blue">{{ section.label }}</p>
                    <h3 class="mt-3 text-2xl font-semibold text-brand-night">{{ section.title }}</h3>
                    <p class="mt-3 text-brand-night/70">{{ section.intro }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article v-for="pack in section.packs" :key="pack.id" class="overflow-hidden rounded-3xl border border-brand-blue/15 bg-brand-ice/80 p-6 transition hover:-translate-y-1 hover:shadow-xl">
                        <h4 class="text-lg font-semibold text-brand-night">{{ pack.title }}</h4>
                        <p class="mt-2 text-brand-night/70">{{ pack.subtitle }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span v-for="meta in pack.meta" :key="meta" class="rounded-full bg-brand-blue/10 px-2 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-brand-blue">{{ meta }}</span>
                        </div>
                        <p v-if="pack.season" class="mt-4 text-sm text-brand-night/70"><strong>{{ content.season }}:</strong> {{ pack.season }}</p>
                    </article>
                </div>
            </article>
        </div>
    </section>
</template>
