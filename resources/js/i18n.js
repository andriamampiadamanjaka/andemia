import { computed, ref } from 'vue';

const supportedLocales = ['fr', 'en'];
const defaultLocale = 'fr';

const getInitialLocale = () => {
    if (typeof window === 'undefined') {
        return defaultLocale;
    }

    const storedLocale = window.localStorage.getItem('andemia-locale');

    return supportedLocales.includes(storedLocale) ? storedLocale : defaultLocale;
};

export const locale = ref(getInitialLocale());

export const setLocale = (nextLocale) => {
    if (!supportedLocales.includes(nextLocale)) {
        return;
    }

    locale.value = nextLocale;

    if (typeof window !== 'undefined') {
        window.localStorage.setItem('andemia-locale', nextLocale);
        document.documentElement.lang = nextLocale;
    }
};

export const isFrench = computed(() => locale.value === 'fr');

export const choose = (translations) => computed(() => translations[locale.value] ?? translations[defaultLocale]);
