<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { choose, locale } from '@/i18n';

defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
});

const copy = choose({
    fr: {
        title: 'Blog Andemia',
        eyebrow: 'Carnet de voyage',
        intro: 'Inspirations, conseils et notes de terrain pour imaginer un voyage plus fluide, plus beau et plus personnel a Madagascar.',
        latest: 'Derniers articles',
        read: 'Lire l article',
        empty: 'Aucun article publie pour le moment.',
    },
    en: {
        title: 'Andemia Blog',
        eyebrow: 'Travel journal',
        intro: 'Inspiration, advice and field notes to imagine a smoother, more beautiful and more personal journey in Madagascar.',
        latest: 'Latest articles',
        read: 'Read article',
        empty: 'No published article yet.',
    },
});

const localized = (value) => {
    if (!value || typeof value !== 'object') {
        return value ?? '';
    }

    return value[locale.value] ?? value.fr ?? value.en ?? '';
};
</script>

<template>
    <Head :title="copy.title" />

    <GuestLayout>
        <section class="bg-brand-gradient py-24 text-brand-ice">
            <div class="mx-auto max-w-6xl px-6">
                <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">{{ copy.eyebrow }}</p>
                <h1 class="mt-4 text-4xl font-semibold sm:text-6xl">{{ copy.title }}</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-brand-ice/80">{{ copy.intro }}</p>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 py-16">
            <div class="mb-10 flex items-end justify-between gap-6">
                <div>
                    <p class="text-sm uppercase tracking-[0.28em] text-brand-blue">Andemia notes</p>
                    <h2 class="mt-2 text-3xl font-semibold text-brand-night">{{ copy.latest }}</h2>
                </div>
            </div>

            <p v-if="posts.length === 0" class="dynamic-surface border border-brand-blue/20 bg-white p-8 text-center text-brand-night/70">
                {{ copy.empty }}
            </p>

            <div v-else class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="post in posts"
                    :key="post.id"
                    class="dynamic-surface group overflow-hidden border border-brand-blue/20 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                >
                    <Link :href="route('blog.show', post.slug)" class="block">
                        <img
                            v-if="post.imageUrl"
                            :src="post.imageUrl"
                            :alt="localized(post.title)"
                            class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                        />
                        <div v-else class="flex h-56 w-full items-center justify-center bg-brand-night text-brand-ice">
                            {{ localized(post.category) || 'Andemia' }}
                        </div>
                    </Link>

                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4 text-xs uppercase tracking-[0.2em] text-brand-blue">
                            <span>{{ localized(post.category) }}</span>
                            <span>{{ post.publishedAt }}</span>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold leading-snug text-brand-night">
                            <Link :href="route('blog.show', post.slug)" class="hover:text-brand-blue">
                                {{ localized(post.title) }}
                            </Link>
                        </h3>
                        <p class="mt-3 line-clamp-3 text-sm leading-6 text-brand-night/68">{{ localized(post.excerpt) }}</p>
                        <Link :href="route('blog.show', post.slug)" class="mt-5 inline-flex text-sm font-semibold text-brand-blue hover:text-brand-night">
                            {{ copy.read }}
                        </Link>
                    </div>
                </article>
            </div>
        </section>
    </GuestLayout>
</template>
