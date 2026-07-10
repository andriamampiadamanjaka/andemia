<script setup>
import { nextTick, onMounted, ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { choose } from '@/i18n';
import video0 from '../../video/video0.mp4';
import video1 from '../../video/video1.mp4';
import video2 from '../../video/video2.mp4';

const videos = [video0, video1, video2];
const currentVideoIndex = ref(0);
const nextVideoIndex = ref(1);
const currentVideoRef = ref(null);
const nextVideoRef = ref(null);
const isTransitioning = ref(false);

const copy = choose({
    fr: {
        heroEyebrow: 'Our Story',
        heroTitle: 'ANDEMIA PRESTIGE TRAVEL',
        heroText: 'Une histoire malgache, une vision luxe, une invitation a vivre Madagascar autrement.',
        storyEyebrow: 'Notre histoire',
        storyTitle: 'Creee en 2026 par trois jeunes entrepreneurs malgaches',
        storyParagraphs: [
            'Andemia Prestige Travel est nee d un amour profond pour Madagascar et du desir de partager ses experiences les plus extraordinaires avec le monde.',
            'Plus qu un tour operateur, nous sommes nous-memes voyageurs. Nous avons grandi sur ces routes, sous ces baobabs anciens, a travers ces forets tropicales et le long de ces rivages preserves. Notre lien avec Madagascar est personnel, authentique et durable.',
            'Fiers d etre 100% malgaches et operes localement, nous creons des voyages de luxe sur mesure qui combinent exclusivite, authenticite et rencontres significatives. Chaque guide est personnellement forme par notre equipe pour offrir un service exceptionnel et des experiences inoubliables.',
        ],
        facts: [
            ['2026', 'Annee de fondation'],
            ['100%', 'Malgache et local'],
            ['3', 'Jeunes entrepreneurs'],
        ],
        valuesEyebrow: 'Nos valeurs',
        valuesTitle: 'Une maniere plus responsable de creer le voyage premium',
        values: [
            ['Local First', 'Soutenir les communautes, les talents et les entreprises locales.'],
            ['Sustainability', 'Proteger l environnement unique de Madagascar pour les generations futures.'],
            ['Transparency', 'Construire la confiance avec honnetete, clarte et integrite.'],
            ['Adventure, Reimagined', 'Creer des voyages immersifs qui vont au-dela de l ordinaire.'],
        ],
    },
    en: {
        heroEyebrow: 'Our Story',
        heroTitle: 'ANDEMIA PRESTIGE TRAVEL',
        heroText: 'A Malagasy story, a luxury vision, an invitation to experience Madagascar differently.',
        storyEyebrow: 'Our Story',
        storyTitle: 'Founded in 2026 by three young Malagasy entrepreneurs',
        storyParagraphs: [
            'Andemia Prestige Travel was born from a deep love for Madagascar and a desire to share its most extraordinary experiences with the world.',
            'More than a tour operator, we are travelers ourselves. We grew up on these roads, beneath these ancient baobabs, through these rainforests, and along these pristine shores. Our connection to Madagascar is personal, authentic, and lifelong.',
            'Proudly 100% Malagasy-owned and locally operated, we create tailor-made luxury journeys that combine exclusivity, authenticity, and meaningful encounters. Every guide is personally trained by our team to deliver exceptional service and unforgettable experiences.',
        ],
        facts: [
            ['2026', 'Founded'],
            ['100%', 'Malagasy-owned'],
            ['3', 'Young entrepreneurs'],
        ],
        valuesEyebrow: 'Our Values',
        valuesTitle: 'A more responsible way to craft premium travel',
        values: [
            ['Local First', 'Supporting local communities, talents, and businesses.'],
            ['Sustainability', 'Protecting Madagascar unique environment for future generations.'],
            ['Transparency', 'Building trust through honesty, clarity and integrity.'],
            ['Adventure, Reimagined', 'Creating immersive journeys beyond the ordinary.'],
        ],
    },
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

onMounted(() => {
    startPlayback();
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

            <div class="absolute inset-0 bg-brand-night/50" />

            <div class="hero-copy relative z-10 flex h-full items-center justify-center px-6 text-center text-brand-ice">
                <div class="max-w-4xl">
                    <p class="text-sm uppercase tracking-[0.35em] text-brand-blue">{{ copy.heroEyebrow }}</p>
                    <h1 class="mt-5 text-4xl font-bold sm:text-6xl">{{ copy.heroTitle }}</h1>
                    <p class="mt-6 text-lg leading-8 text-brand-ice/90 sm:text-2xl">{{ copy.heroText }}</p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 py-16">
            <div class="mb-8">
                <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">{{ copy.storyEyebrow }}</p>
                <h2 class="mt-2 max-w-4xl text-3xl font-semibold text-brand-night sm:text-4xl">{{ copy.storyTitle }}</h2>
            </div>

            <div class="dynamic-surface overflow-hidden rounded-lg border border-brand-blue/20 bg-white shadow-[0_24px_70px_rgb(7_19_23/0.08)]">
                <div class="grid gap-0 lg:grid-cols-[0.82fr_1.18fr]">
                    <div class="bg-brand-gradient p-8 text-brand-ice sm:p-10">
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-brand-blue">{{ copy.storyEyebrow }}</p>
                        <div class="mt-10 grid gap-5">
                            <div v-for="fact in copy.facts" :key="fact[1]" class="rounded-lg border border-brand-ice/15 bg-brand-ice/10 p-5 backdrop-blur">
                                <p class="text-4xl font-semibold">{{ fact[0] }}</p>
                                <p class="mt-2 text-sm text-brand-ice/75">{{ fact[1] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 p-8 sm:p-10">
                        <p
                            v-for="paragraph in copy.storyParagraphs"
                            :key="paragraph"
                            class="text-base leading-8 text-brand-night/72"
                        >
                            {{ paragraph }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 pb-20">
            <div class="mb-8">
                <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">{{ copy.valuesEyebrow }}</p>
                <h2 class="mt-2 max-w-4xl text-3xl font-semibold text-brand-night sm:text-4xl">{{ copy.valuesTitle }}</h2>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <article
                    v-for="(value, index) in copy.values"
                    :key="value[0]"
                    class="dynamic-surface group rounded-lg border border-brand-blue/15 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-blue/45 hover:shadow-xl"
                >
                    <div class="mb-5 flex items-center justify-between">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-blue text-sm font-bold text-brand-ice shadow-lg shadow-brand-blue/20">
                            {{ String(index + 1).padStart(2, '0') }}
                        </span>
                        <span class="h-px flex-1 bg-brand-blue/20 ms-4 transition group-hover:bg-brand-blue/50" />
                    </div>
                    <h3 class="text-xl font-semibold text-brand-night">{{ value[0] }}</h3>
                    <p class="mt-3 leading-7 text-brand-night/70">{{ value[1] }}</p>
                </article>
            </div>
        </section>
    </GuestLayout>
</template>
