<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { locale, setLocale, choose } from '@/i18n';

const props = defineProps({
    overlayHeader: {
        type: Boolean,
        default: false,
    },
});

const isScrolled = ref(false);
const isMobileMenuOpen = ref(false);
const isLanguageMenuOpen = ref(false);
const page = usePage();
const partnerLogos = computed(() => page.props.partnerLogos || []);
const languages = [
    { code: 'fr', label: 'Francais', shortLabel: 'FR' },
    { code: 'en', label: 'English', shortLabel: 'EN' },
];
const currentLanguage = computed(() => languages.find((language) => language.code === locale.value) || languages[0]);

const copy = choose({
    fr: {
        nav: {
            about: 'A propos',
            destination: 'Destination',
            luxury: 'Voyages de luxe',
            classic: 'Madagascar classique',
            blog: 'Blog',
            contact: 'Contact',
        },
        menu: 'Ouvrir le menu',
        footer: 'Tous droits reserves.',
        partners: 'Nos partenaires',
        whatsapp: {
            label: 'WhatsApp',
            prompt: 'Discuter avec nous',
            message: 'Bonjour Andemia, je souhaite organiser un voyage a Madagascar.',
        },
    },
    en: {
        nav: {
            about: 'About us',
            destination: 'Destination',
            luxury: 'Luxury Journeys',
            classic: 'Classic Madagascar',
            blog: 'Blog',
            contact: 'Contact',
        },
        menu: 'Open menu',
        footer: 'All rights reserved.',
        partners: 'Our partners',
        whatsapp: {
            label: 'WhatsApp',
            prompt: 'Chat with us',
            message: 'Hello Andemia, I would like to plan a journey in Madagascar.',
        },
    },
});

const whatsappNumber = import.meta.env.VITE_WHATSAPP_NUMBER || '';
const whatsappUrl = computed(() => {
    const text = encodeURIComponent(copy.value.whatsapp.message);

    return whatsappNumber
        ? `https://wa.me/${whatsappNumber}?text=${text}`
        : `https://wa.me/?text=${text}`;
});

const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

const toggleLanguageMenu = () => {
    isLanguageMenuOpen.value = !isLanguageMenuOpen.value;
};

const chooseLanguage = (languageCode) => {
    setLocale(languageCode);
    isLanguageMenuOpen.value = false;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
    handleScroll();
    document.documentElement.lang = locale.value;
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <div class="min-h-screen bg-brand-ice">
        <header
            :class="[
                'w-full z-50 transition-all duration-300',
                props.overlayHeader
                    ? isScrolled
                        ? 'fixed inset-x-0 top-0 bg-brand-night/85 backdrop-blur-md shadow-lg'
                        : 'absolute inset-x-0 top-0'
                    : 'sticky top-0 bg-brand-ice/90 backdrop-blur-md shadow-sm'
            ]"
        >
           <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-2">
                <Link href="/" class="flex shrink-0 items-center" :class="props.overlayHeader ? 'text-brand-ice' : 'text-brand-night'">
                    <img src="../../image/logo2.png" alt="Andemia logo" class="h-16 w-auto object-contain" />
                    <span class="hidden font-semibold tracking-wide sm:inline"> <img src="../../image/logo3.png" alt="Andemia logo" class="h-16 w-auto object-contain" /></span>
                </Link>

                <nav class="ml-auto hidden items-center gap-6 md:flex" :class="props.overlayHeader ? 'text-brand-ice/90' : 'text-brand-night/75'">
                    <Link href="/about" class="transition hover:text-brand-blue">{{ copy.nav.about }}</Link>
                    <Link href="/destination" class="transition hover:text-brand-blue">{{ copy.nav.destination }}</Link>
                    <Link href="/luxury-journeys" class="transition hover:text-brand-blue">{{ copy.nav.luxury }}</Link>
                    <Link href="/classic-madagascar" class="transition hover:text-brand-blue">{{ copy.nav.classic }}</Link>
                    <Link href="/blog" class="transition hover:text-brand-blue">{{ copy.nav.blog }}</Link>
                    <Link href="/contact" class="transition hover:text-brand-blue">{{ copy.nav.contact }}</Link>
                </nav>

                <div
                    class="relative hidden md:block"
                >
                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-full border px-3 py-1.5 text-sm font-semibold transition"
                        :class="props.overlayHeader ? 'border-brand-ice/30 text-brand-ice hover:border-brand-blue' : 'border-brand-blue/30 text-brand-night hover:bg-brand-blue/10'"
                        @click="toggleLanguageMenu"
                    >
                        <span>{{ currentLanguage.shortLabel }}</span>
                        <span class="text-xs">▾</span>
                    </button>

                    <div
                        v-if="isLanguageMenuOpen"
                        class="absolute right-0 top-full z-[70] mt-2 w-40 overflow-hidden rounded-lg border border-brand-blue/15 bg-white py-1 text-brand-night shadow-xl"
                    >
                        <button
                            v-for="language in languages"
                            :key="language.code"
                            type="button"
                            class="flex w-full items-center justify-between px-4 py-2 text-left text-sm transition hover:bg-brand-blue/10"
                            :class="locale === language.code ? 'font-semibold text-brand-blue' : 'text-brand-night'"
                            @click="chooseLanguage(language.code)"
                        >
                            <span>{{ language.label }}</span>
                            <span>{{ language.shortLabel }}</span>
                        </button>
                    </div>
                </div>

                <button
                    class="rounded-full border p-2 md:hidden"
                    :class="props.overlayHeader ? 'border-brand-ice/30 text-brand-ice' : 'border-brand-blue/30 text-brand-night'"
                    type="button"
                    @click="toggleMobileMenu"
                >
                    <span class="sr-only">{{ copy.menu }}</span>
                    <span class="block h-0.5 w-5 bg-current" />
                    <span class="mt-1 block h-0.5 w-5 bg-current" />
                    <span class="mt-1 block h-0.5 w-5 bg-current" />
                </button>
            </div>

            <Transition name="menu-drop">
                <div v-if="isMobileMenuOpen" class="border-t border-brand-ice/10 bg-brand-night/90 px-6 py-4 md:hidden">
                    <nav class="flex flex-col gap-3 text-brand-ice">
                        <Link href="/about" class="transition hover:text-brand-blue" @click="isMobileMenuOpen = false">{{ copy.nav.about }}</Link>
                        <Link href="/destination" class="transition hover:text-brand-blue" @click="isMobileMenuOpen = false">{{ copy.nav.destination }}</Link>
                        <Link href="/luxury-journeys" class="transition hover:text-brand-blue" @click="isMobileMenuOpen = false">{{ copy.nav.luxury }}</Link>
                        <Link href="/classic-madagascar" class="transition hover:text-brand-blue" @click="isMobileMenuOpen = false">{{ copy.nav.classic }}</Link>
                        <Link href="/blog" class="transition hover:text-brand-blue" @click="isMobileMenuOpen = false">{{ copy.nav.blog }}</Link>
                        <Link href="/contact" class="transition hover:text-brand-blue" @click="isMobileMenuOpen = false">{{ copy.nav.contact }}</Link>
                        <div class="mt-2 w-fit">
                            <button
                                type="button"
                                class="flex items-center gap-2 rounded-full border border-white/30 px-3 py-1.5 text-sm font-semibold text-brand-ice"
                                @click="toggleLanguageMenu"
                            >
                                <span>{{ currentLanguage.shortLabel }}</span>
                                <span class="text-xs">▾</span>
                            </button>

                            <div v-if="isLanguageMenuOpen" class="mt-2 w-40 overflow-hidden rounded-lg border border-white/10 bg-brand-ice py-1 text-brand-night shadow-xl">
                                <button
                                    v-for="language in languages"
                                    :key="language.code"
                                    type="button"
                                    class="flex w-full items-center justify-between px-4 py-2 text-left text-sm transition hover:bg-brand-blue/10"
                                    :class="locale === language.code ? 'font-semibold text-brand-blue' : 'text-brand-night'"
                                    @click="chooseLanguage(language.code)"
                                >
                                    <span>{{ language.label }}</span>
                                    <span>{{ language.shortLabel }}</span>
                                </button>
                            </div>
                        </div>
                    </nav>
                </div>
            </Transition>
        </header>

        <main class="page-flow" :class="props.overlayHeader ? 'w-full' : 'mx-auto max-w-7xl px-6 py-10'">
            <slot />
        </main>

        <footer class="mt-10 bg-brand-night text-brand-ice">
            <div class="mx-auto max-w-7xl px-6 py-8">
                <section v-if="partnerLogos.length" class="border-b border-brand-ice/10 pb-8">
                    <p class="text-center text-xs font-semibold uppercase tracking-[0.28em] text-brand-blue">{{ copy.partners }}</p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                        <component
                            :is="partner.website_url ? 'a' : 'div'"
                            v-for="partner in partnerLogos"
                            :key="partner.id"
                            :href="partner.website_url || undefined"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex h-20 w-36 items-center justify-center rounded-lg border border-brand-ice/10 bg-brand-ice/95 p-4 transition hover:-translate-y-1 hover:border-brand-blue/60"
                        >
                            <img :src="partner.logo_url" :alt="partner.name" class="max-h-12 max-w-full object-contain" />
                        </component>
                    </div>
                </section>

                <div class="text-center text-sm text-brand-ice/75" :class="partnerLogos.length ? 'pt-6' : ''">
                    © {{ new Date().getFullYear() }} Andemia. {{ copy.footer }}
                </div>
            </div>
        </footer>

       <a
    :href="whatsappUrl"
    target="_blank"
    rel="noopener noreferrer"
    class="group fixed bottom-5 right-5 z-[90] transition hover:scale-110"
    :aria-label="copy.whatsapp.prompt"
>
    <span class="relative flex h-14 w-14 items-center justify-center rounded-full">
        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#ffffff]/30"></span>

        <svg class="relative h-12 w-12 text-[#ffffff]" viewBox="0 0 32 32" fill="currentColor">
            <path d="M16.04 4C9.4 4 4 9.28 4 15.78c0 2.08.56 4.11 1.62 5.9L4 28l6.48-1.6a12.3 12.3 0 0 0 5.56 1.33C22.68 27.73 28 22.45 28 15.95S22.68 4 16.04 4Zm0 21.74c-1.8 0-3.56-.47-5.1-1.36l-.37-.22-3.84.95 1.03-3.64-.25-.38a9.73 9.73 0 0 1-1.5-5.31c0-5.4 4.5-9.8 10.03-9.8 5.52 0 10.01 4.47 10.01 9.97 0 5.4-4.49 9.79-10.01 9.79Zm5.49-7.33c-.3-.15-1.78-.86-2.05-.96-.27-.1-.47-.15-.67.15-.2.29-.77.96-.94 1.16-.17.19-.35.22-.65.07-.3-.15-1.27-.46-2.42-1.47-.9-.78-1.5-1.74-1.67-2.04-.18-.29-.02-.45.13-.6.14-.13.3-.34.45-.5.15-.18.2-.3.3-.5.1-.19.05-.36-.02-.5-.08-.15-.67-1.58-.92-2.16-.24-.56-.49-.49-.67-.5h-.57c-.2 0-.52.07-.79.36-.27.3-1.04 1-1.04 2.43 0 1.43 1.06 2.82 1.21 3.02.15.19 2.08 3.12 5.05 4.37.7.3 1.25.48 1.68.61.7.22 1.34.19 1.85.12.56-.08 1.78-.71 2.03-1.4.25-.68.25-1.27.17-1.4-.07-.13-.27-.2-.57-.35Z"/>
        </svg>
    </span>
        </a>
    </div>
</template>
