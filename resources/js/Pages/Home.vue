<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { choose } from '@/i18n';
import slides from '../../image/carrousel-images';
const currentSlideIndex = ref(0);
let carouselInterval = null;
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
        <section class="relative h-screen w-full overflow-hidden bg-black">
            <div class="absolute inset-0">
                <img
                    :key="slides[currentSlideIndex]"
                    :src="slides[currentSlideIndex]"
                    class="h-full w-full object-cover transition-opacity duration-1000"
                    alt="Andemia landscape"
                />
            </div>

            <div class="absolute inset-0 bg-black/35" />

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
    </GuestLayout>
</template>
