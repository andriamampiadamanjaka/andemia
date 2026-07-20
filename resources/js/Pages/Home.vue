<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { choose, locale } from '@/i18n';
import slides from '../../image/carrousel-images';
import DestinationPreview from '@/Components/DestinationPreview.vue';

const props = defineProps({
    showcaseSections: { type: Array, default: () => [] },
});

const currentSlideIndex = ref(0);
let carouselInterval = null;

const localized = (value) => value?.[locale.value] ?? value?.fr ?? value?.en ?? '';

const localeSections = computed(() =>
    props.showcaseSections.map((section) => ({
        id: String(section.id),
        label: localized({ fr: section.label_fr, en: section.label_en }),
        title: localized({ fr: section.title_fr, en: section.title_en }),
        intro: localized({ fr: section.intro_fr, en: section.intro_en }),
        packs: (section.packs || []).map((pack) => ({
            id: String(pack.id),
            title: localized({ fr: pack.title_fr, en: pack.title_en }),
            subtitle: localized({ fr: pack.subtitle_fr, en: pack.subtitle_en }),
            theme: localized({ fr: pack.theme_fr, en: pack.theme_en }),
            season: localized({ fr: pack.season_fr, en: pack.season_en }),
            meta: [
                localized({ fr: pack.price_fr, en: pack.price_en }),
                localized({ fr: pack.duration_fr, en: pack.duration_en }),
                localized({ fr: pack.group_size_fr, en: pack.group_size_en }),
            ].filter(Boolean),
        })),
    }))
);

const copy = choose({
    fr: {
        tagline: 'Vivre le luxe autrement',
    },
    en: {
        tagline: 'Living luxury in another way',
    },
});

const startCarousel = () => {
    clearInterval(carouselInterval);
    carouselInterval = setInterval(() => {
        currentSlideIndex.value = (currentSlideIndex.value + 1) % slides.length;
    }, 5000);
};

onMounted(() => {
    startCarousel();
});

onUnmounted(() => {
    clearInterval(carouselInterval);
});
</script>

<template>
    <GuestLayout :overlay-header="true">
        <section class="relative h-screen w-full overflow-hidden bg-brand-night">
            <div class="absolute inset-0">
                <Transition name="swipe" mode="out-in">
                    <img
                        :key="slides[currentSlideIndex]"
                        :src="slides[currentSlideIndex]"
                        class="h-full w-full object-cover"
                        alt="Andemia landscape"
                    />
                </Transition>
            </div>

            <div class="hero-copy relative z-10 flex h-full items-center justify-center px-6 text-center text-white">
                <div class="max-w-3xl">
                    <h1 class="text-4xl font-bold sm:text-5xl">
                        ANDEMIA PRESTIGE TRAVEL
                    </h1>

                    <p class="mt-6 text-lg text-white/90 sm:text-xl">
                        {{ copy.tagline }}
                    </p>
                </div>
            </div>
        </section>
        <!-- Destinations preview (uses shared destination data) -->
        <DestinationPreview :sections="localeSections" />

        <section class="mx-auto max-w-6xl px-6 py-10 text-center">
            <Link
                href="/destination"
                class="inline-flex items-center rounded-full bg-brand-blue px-8 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-brand-night"
            >
                Voir toutes les destinations
            </Link>
        </section>
    </GuestLayout>
</template>
