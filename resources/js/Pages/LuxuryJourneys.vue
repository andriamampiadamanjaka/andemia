<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { choose, locale } from '@/i18n';
import video0 from '../../video/video0.mp4';
import video1 from '../../video/video1.mp4';
import video2 from '../../video/video2.mp4';

const props = defineProps({
    sections: {
        type: Array,
        default: () => [],
    },
});

const videos = [video0, video1, video2];
const currentVideoIndex = ref(0);
const nextVideoIndex = ref(1);
const currentVideoRef = ref(null);
const nextVideoRef = ref(null);
const isTransitioning = ref(false);
const selectedPack = ref(null);
const selectedSection = ref(null);

const copy = choose({
    fr: {
        heroEyebrow: 'Luxury Journeys',
        heroTitle: 'ANDEMIA PRESTIGE TRAVEL',
        heroText: 'Vivre le luxe autrement',
        overviewEyebrow: 'Voyages de luxe a Madagascar',
        overviewTitle: 'Experiences exclusives concues autour d une passion ou d un moment de vie',
        mobilityTitle: 'Mobilite Premium Andemia',
        mobilityText: 'Des sejours haut de gamme avec vols domestiques, charters prives, transferts helicoptere et vehicules premium selon le niveau d exclusivite souhaite.',
        mobilityCards: [
            ['Lodges et hotels signature', 'Selectionnez des sejours raffines dans les plus beaux lieux de Madagascar.'],
            ['Avions prives et helicoptere', 'Reliez les destinations isolees avec une logistique premium.'],
            ['Packs sur mesure', 'Chaque pack peut etre ajuste selon vos dates, passions et attentes.'],
        ],
        signatureEyebrow: 'Nos voyages signature',
        signatureTitle: 'Explorez nos packs et destinations premium',
        emptyTitle: 'Aucun pack publie pour le moment',
        emptyText: 'Ajoutez des sections et des packs depuis le backend pour alimenter cette page.',
        season: 'Saison',
        detailsOpen: 'Voir les details',
        close: 'Fermer',
        highlights: 'Temps forts',
        itinerary: 'Itineraire',
        bookingTitle: 'Comment reserver - Andemia Prestige Travel',
        bookingSteps: [
            ['01. Demande initiale', 'Envoyez vos dates, le nombre de participants et vos centres d interet par e-mail ou WhatsApp. Reponse sous 24h.'],
            ['02. Questionnaire personnalise', 'Nous vous envoyons un questionnaire pour comprendre vos attentes et affiner l itineraire.'],
            ['03. Cotation sur mesure', 'Vous recevez sous 48h une cotation detaillee avec programme, hebergements, inclusions et tarif final.'],
            ['04. Confirmation', 'Un acompte confirme votre reservation, avec un dossier voyageur envoye avant le depart.'],
        ],
    },
    en: {
        heroEyebrow: 'Luxury Journeys',
        heroTitle: 'ANDEMIA PRESTIGE TRAVEL',
        heroText: 'Living luxury in another way',
        overviewEyebrow: 'Luxury travel in Madagascar',
        overviewTitle: 'Exclusive experiences built around a passion or a life moment',
        mobilityTitle: 'Andemia Premium Mobility',
        mobilityText: 'High-end journeys with domestic flights, private charters, helicopter transfers and premium vehicles depending on the level of exclusivity you want.',
        mobilityCards: [
            ['Signature lodges and hotels', 'Select refined stays in Madagascar most beautiful places.'],
            ['Private planes and helicopters', 'Reach remote destinations with premium logistics.'],
            ['Tailor-made packs', 'Each pack can be adjusted around your dates, passions and expectations.'],
        ],
        signatureEyebrow: 'Our Signature Journeys',
        signatureTitle: 'Explore our premium packs and destinations',
        emptyTitle: 'No published pack yet',
        emptyText: 'Add sections and packs from the backend to feed this page.',
        season: 'Season',
        detailsOpen: 'View details',
        close: 'Close',
        highlights: 'Highlights',
        itinerary: 'Itinerary',
        bookingTitle: 'How to book - Andemia Prestige Travel',
        bookingSteps: [
            ['01. Initial request', 'Send your dates, number of guests and interests by email or WhatsApp. Response within 24 hours.'],
            ['02. Personalized questionnaire', 'We send a questionnaire to understand your expectations and refine the itinerary.'],
            ['03. Tailor-made quotation', 'Within 48 hours you receive a detailed quotation with program, accommodations, inclusions and final rate.'],
            ['04. Confirmation', 'A deposit confirms your booking, with a traveler file sent before departure.'],
        ],
    },
});

const localized = (value) => {
    if (!value || typeof value !== 'object') {
        return value ?? '';
    }

    return value[locale.value] ?? value.fr ?? value.en ?? '';
};

const mediaIsVideo = (pack) => pack?.mediaType === 'video';

const sectionsWithPacks = computed(() =>
    props.sections.map((section) => ({
        ...section,
        labelText: localized(section.label),
        titleText: localized(section.title),
        introText: localized(section.intro),
        packs: (section.packs || []).map((pack) => ({
            ...pack,
            titleText: localized(pack.title),
            priceText: localized(pack.price),
            durationText: localized(pack.duration),
            groupText: localized(pack.group),
            seasonText: localized(pack.season),
            themeText: localized(pack.theme),
            subtitleText: localized(pack.subtitle),
            descriptionText: localized(pack.description),
            highlightsList: pack.highlights?.[locale.value] ?? pack.highlights?.fr ?? [],
            itineraryList: pack.itinerary?.[locale.value] ?? pack.itinerary?.fr ?? [],
        })),
    }))
);

const currentSection = computed(() =>
    sectionsWithPacks.value.find((section) => section.id === selectedSection.value) || sectionsWithPacks.value[0]
);

watch(
    sectionsWithPacks,
    (sections) => {
        if (!selectedSection.value && sections.length > 0) {
            selectedSection.value = sections[0].id;
        }
    },
    { immediate: true }
);

watch(selectedPack, (pack) => {
    document.body.style.overflow = pack ? 'hidden' : '';
});

const playNextVideo = () => {
    if (isTransitioning.value) return;

    isTransitioning.value = true;
    const nextIndex = (currentVideoIndex.value + 1) % videos.length;
    nextVideoIndex.value = nextIndex;

    nextTick(() => {
        nextVideoRef.value?.play().catch(() => {});
    });

    setTimeout(() => {
        currentVideoIndex.value = nextIndex;
        isTransitioning.value = false;
        nextTick(() => {
            currentVideoRef.value?.play().catch(() => {});
        });
    }, 800);
};

const startPlayback = async () => {
    await nextTick();
    currentVideoRef.value?.play().catch(() => {});
    nextVideoRef.value?.play().catch(() => {});
};

const openPackDetails = (pack) => {
    selectedPack.value = pack;
};

const closePackDetails = () => {
    selectedPack.value = null;
};

const selectSection = (sectionId) => {
    selectedSection.value = sectionId;
    selectedPack.value = null;
};

const handleKeydown = (event) => {
    if (event.key === 'Escape') {
        closePackDetails();
    }
};

onMounted(() => {
    startPlayback();
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.body.style.overflow = '';
    window.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <GuestLayout :overlay-header="true">
        <section class="relative h-screen w-full overflow-hidden bg-brand-night">
            <video
                ref="currentVideoRef"
                :key="videos[currentVideoIndex]"
                class="hero-media absolute inset-0 h-full w-full object-cover transition-opacity duration-800"
                :class="isTransitioning ? 'opacity-0' : 'opacity-100'"
                :src="videos[currentVideoIndex]"
                autoplay
                muted
                playsinline
                preload="auto"
                controlslist="nodownload noplaybackrate"
                disablePictureInPicture
                oncontextmenu="return false;"
                @canplay="startPlayback"
                @ended="playNextVideo"
            />

            <video
                ref="nextVideoRef"
                :key="videos[nextVideoIndex]"
                class="hero-media absolute inset-0 h-full w-full object-cover transition-opacity duration-800"
                :class="isTransitioning ? 'opacity-100' : 'opacity-0'"
                :src="videos[nextVideoIndex]"
                autoplay
                muted
                playsinline
                preload="auto"
                controlslist="nodownload noplaybackrate"
                disablePictureInPicture
                oncontextmenu="return false;"
                @canplay="startPlayback"
            />

            <div class="absolute inset-0 bg-brand-night/45" />

            <div class="hero-copy relative z-10 flex h-full items-center justify-center px-6 text-center text-brand-ice">
                <div class="max-w-4xl">
                    <p class="text-sm uppercase tracking-[0.35em] text-brand-blue">{{ copy.heroEyebrow }}</p>
                    <h1 class="mt-5 text-4xl font-bold sm:text-6xl">
                        {{ copy.heroTitle }}
                    </h1>

                    <p class="mt-6 text-lg text-brand-ice/90 sm:text-2xl">
                        {{ copy.heroText }}
                    </p>
                </div>
            </div>
        </section>

        <section id="overview" class="mx-auto max-w-6xl px-6 py-16">
            <div class="mb-8">
                <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">{{ copy.overviewEyebrow }}</p>
                <h2 class="mt-2 text-3xl font-semibold text-brand-night">{{ copy.overviewTitle }}</h2>
            </div>

            <div class="dynamic-surface overflow-hidden rounded-lg border border-brand-blue/20 bg-white shadow-[0_24px_70px_rgb(7_19_23/0.08)]">
                <div class="border-b border-brand-blue/10 bg-gradient-to-r from-brand-ice via-white to-brand-blue/10 px-6 py-7 sm:px-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.32em] text-brand-blue">{{ copy.overviewEyebrow }}</p>
                    <h3 class="mt-3 text-2xl font-semibold text-brand-night sm:text-3xl">{{ copy.mobilityTitle }}</h3>
                    <p class="mt-4 max-w-4xl text-base leading-7 text-brand-night/70">{{ copy.mobilityText }}</p>
                </div>

                <div class="grid gap-4 p-6 sm:p-8 md:grid-cols-3">
                    <div
                        v-for="(card, index) in copy.mobilityCards"
                        :key="card[0]"
                        class="dynamic-surface group relative rounded-lg border border-brand-blue/15 bg-brand-ice p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-blue/45 hover:bg-white hover:shadow-xl"
                    >
                        <div class="mb-5 flex items-center justify-between">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-blue text-sm font-bold text-brand-ice shadow-lg shadow-brand-blue/20">
                                {{ String(index + 1).padStart(2, '0') }}
                            </span>
                            <span class="h-px flex-1 bg-brand-blue/20 ms-4 transition group-hover:bg-brand-blue/50" />
                        </div>
                        <h4 class="text-base font-semibold text-brand-night">{{ card[0] }}</h4>
                        <p class="mt-3 text-sm leading-6 text-brand-night/70">{{ card[1] }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 py-4">
            <div class="mb-8">
                <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">{{ copy.signatureEyebrow }}</p>
                <h2 class="mt-2 text-3xl font-semibold text-brand-night">{{ copy.signatureTitle }}</h2>
            </div>

            <div v-if="sectionsWithPacks.length === 0" class="border border-brand-blue/20 bg-white p-8 text-center shadow-sm">
                <h3 class="text-2xl font-semibold text-brand-night">{{ copy.emptyTitle }}</h3>
                <p class="mt-3 text-brand-night/70">{{ copy.emptyText }}</p>
            </div>

            <template v-else>
                <nav class="sticky top-20 z-20 mb-8 border border-brand-blue/20 bg-brand-ice/90 px-3 py-3 shadow-sm backdrop-blur">
                    <div class="flex flex-wrap justify-center gap-2">
                        <button
                            v-for="section in sectionsWithPacks"
                            :key="section.id"
                            @click="selectSection(section.id)"
                            :class="[
                                'px-4 py-2 text-sm font-medium transition',
                                currentSection?.id === section.id
                                    ? 'bg-brand-blue text-brand-ice'
                                    : 'text-brand-night/75 hover:bg-brand-blue/10'
                            ]"
                        >
                            {{ section.labelText }}
                        </button>
                    </div>
                </nav>

                <div v-if="currentSection" class="dynamic-surface border border-brand-blue/20 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">{{ currentSection.labelText }}</p>
                        <h3 class="mt-2 text-2xl font-semibold text-brand-night">{{ currentSection.titleText }}</h3>
                        <p class="mt-3 max-w-2xl text-brand-night/70">{{ currentSection.introText }}</p>
                    </div>

                    <div class="grid gap-8 lg:grid-cols-2">
                        <article
                            v-for="pack in currentSection.packs"
                            :id="`pack-${pack.id}`"
                            :key="pack.id"
                            class="dynamic-surface group scroll-mt-28 overflow-hidden border border-brand-blue/20 bg-white shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-xl"
                        >
                            <div v-if="pack.mediaUrl" class="overflow-hidden">
                                <video
                                    v-if="mediaIsVideo(pack)"
                                    :src="pack.mediaUrl"
                                    class="h-56 w-full object-cover"
                                    muted
                                    loop
                                    playsinline
                                />
                                <img
                                    v-else
                                    :src="pack.mediaUrl"
                                    :alt="pack.titleText"
                                    class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                                />
                            </div>
                            <div class="p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <h4 class="text-xl font-semibold text-brand-night">{{ pack.titleText }}</h4>
                                    <span v-if="pack.themeText" class="bg-brand-blue/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-brand-blue">
                                        {{ pack.themeText }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm uppercase tracking-[0.2em] text-brand-blue">
                                    {{ [pack.priceText, pack.durationText, pack.groupText].filter(Boolean).join(' - ') }}
                                </p>
                                <p v-if="pack.seasonText" class="mt-2 text-sm text-brand-night/55">{{ copy.season }} : {{ pack.seasonText }}</p>
                                <p class="mt-4 text-brand-night/75">{{ pack.subtitleText }}</p>
                                <p class="mt-3 line-clamp-3 text-brand-night/65">{{ pack.descriptionText }}</p>

                                <button
                                    class="mt-6 bg-brand-night px-5 py-2.5 text-sm font-medium text-brand-ice transition hover:bg-brand-blue"
                                    @click="openPackDetails(pack)"
                                >
                                    {{ copy.detailsOpen }}
                                </button>
                            </div>
                        </article>
                    </div>
                </div>
            </template>
        </section>

        <section id="booking" class="mx-auto max-w-6xl px-6 pb-20">
            <div class="dynamic-surface bg-brand-blue/10 p-8 md:p-12">
                <h2 class="text-3xl font-semibold text-brand-night">{{ copy.bookingTitle }}</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    <div v-for="step in copy.bookingSteps" :key="step[0]">
                        <h3 class="text-lg font-semibold text-brand-night">{{ step[0] }}</h3>
                        <p class="mt-2 text-brand-night/70">{{ step[1] }}</p>
                    </div>
                </div>
            </div>
        </section>

        <Teleport to="body">
            <Transition name="modal">
                <div
                    v-if="selectedPack"
                    class="fixed inset-0 z-[100] flex items-center justify-center bg-brand-night/85 p-4 backdrop-blur-sm"
                    @click.self="closePackDetails"
                >
                    <article class="grid max-h-[92vh] w-full max-w-6xl overflow-hidden bg-white shadow-2xl lg:grid-cols-[1.25fr_0.75fr]">
                        <div class="relative min-h-[320px] bg-brand-night lg:min-h-[720px]">
                            <video
                                v-if="mediaIsVideo(selectedPack) && selectedPack.mediaUrl"
                                :src="selectedPack.mediaUrl"
                                class="h-full w-full object-cover"
                                controls
                                autoplay
                                muted
                                playsinline
                            />
                            <img
                                v-else-if="selectedPack.mediaUrl"
                                :src="selectedPack.mediaUrl"
                                :alt="selectedPack.titleText"
                                class="h-full w-full object-cover"
                            />
                            <div v-else class="flex h-full items-center justify-center bg-brand-night text-brand-ice">
                                {{ selectedPack.titleText }}
                            </div>
                            <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-night/80 to-transparent p-6 text-brand-ice lg:hidden">
                                <h3 class="text-2xl font-semibold">{{ selectedPack.titleText }}</h3>
                                <p class="mt-2 text-sm text-brand-ice/80">{{ selectedPack.subtitleText }}</p>
                            </div>
                        </div>

                        <div class="modal-copy relative max-h-[calc(92vh-320px)] overflow-y-scroll p-6 sm:p-8 lg:max-h-[92vh]">
                            <button
                                type="button"
                                class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center bg-brand-night text-xl leading-none text-brand-ice transition hover:bg-brand-blue"
                                :aria-label="copy.close"
                                @click="closePackDetails"
                            >
                                ×
                            </button>

                            <div class="pr-12">
                                <p v-if="selectedPack.themeText" class="text-sm uppercase tracking-[0.25em] text-brand-blue">{{ selectedPack.themeText }}</p>
                                <h3 class="mt-3 text-3xl font-semibold text-brand-night">{{ selectedPack.titleText }}</h3>
                                <p class="mt-3 text-sm uppercase tracking-[0.18em] text-brand-blue">
                                    {{ [selectedPack.priceText, selectedPack.durationText, selectedPack.groupText].filter(Boolean).join(' - ') }}
                                </p>
                                <p v-if="selectedPack.seasonText" class="mt-2 text-sm text-brand-night/55">{{ copy.season }} : {{ selectedPack.seasonText }}</p>
                            </div>

                            <p class="mt-6 text-lg font-medium text-brand-night">{{ selectedPack.subtitleText }}</p>
                            <p class="mt-4 leading-7 text-brand-night/70">{{ selectedPack.descriptionText }}</p>

                            <div v-if="selectedPack.highlightsList.length" class="mt-8">
                                <h4 class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-night">{{ copy.highlights }}</h4>
                                <ul class="mt-4 space-y-3 text-sm text-brand-night/70">
                                    <li v-for="highlight in selectedPack.highlightsList" :key="highlight" class="border-l-2 border-brand-blue pl-4">
                                        {{ highlight }}
                                    </li>
                                </ul>
                            </div>

                            <div v-if="selectedPack.itineraryList.length" class="mt-8">
                                <h4 class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-night">{{ copy.itinerary }}</h4>
                                <ol class="mt-4 space-y-3 text-sm text-brand-night/70">
                                    <li v-for="step in selectedPack.itineraryList" :key="step" class="border-l-2 border-brand-blue/25 pl-4">
                                        {{ step }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </article>
                </div>
            </Transition>
        </Teleport>
    </GuestLayout>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-copy {
    scrollbar-color: rgb(var(--brand-blue)) rgb(var(--brand-ice));
    scrollbar-width: thin;
}

.modal-copy::-webkit-scrollbar {
    width: 10px;
}

.modal-copy::-webkit-scrollbar-track {
    background: rgb(var(--brand-ice));
}

.modal-copy::-webkit-scrollbar-thumb {
    background: rgb(var(--brand-blue));
    border: 2px solid rgb(var(--brand-ice));
}
</style>
