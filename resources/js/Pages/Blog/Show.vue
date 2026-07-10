<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { choose, locale } from '@/i18n';

const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
    relatedPosts: {
        type: Array,
        default: () => [],
    },
});

const copy = choose({
    fr: {
        back: 'Retour au blog',
        related: 'A lire aussi',
        read: 'Lire',
    },
    en: {
        back: 'Back to blog',
        related: 'More to read',
        read: 'Read',
    },
});

const localized = (value) => {
    if (!value || typeof value !== 'object') {
        return value ?? '';
    }

    return value[locale.value] ?? value.fr ?? value.en ?? '';
};

const paragraphs = computed(() =>
    localized(props.post.body)
        .split(/\n+/)
        .map((paragraph) => paragraph.trim())
        .filter(Boolean)
);
</script>

<template>
    <Head :title="localized(post.title)" />

    <GuestLayout>
        <article>
            <section class="relative overflow-hidden bg-brand-night text-brand-ice">
                <img
                    v-if="post.imageUrl"
                    :src="post.imageUrl"
                    :alt="localized(post.title)"
                    class="absolute inset-0 h-full w-full object-cover opacity-45"
                />
                <div class="absolute inset-0 bg-brand-night/55" />
                <div class="relative mx-auto max-w-5xl px-6 py-24">
                    <Link :href="route('blog.index')" class="text-sm font-semibold text-brand-ice/80 hover:text-brand-blue">
                        {{ copy.back }}
                    </Link>
                    <p class="mt-10 text-sm uppercase tracking-[0.28em] text-brand-blue">{{ localized(post.category) }}</p>
                    <h1 class="mt-4 max-w-4xl text-4xl font-semibold leading-tight sm:text-6xl">{{ localized(post.title) }}</h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-brand-ice/82">{{ localized(post.excerpt) }}</p>
                    <p class="mt-6 text-sm uppercase tracking-[0.2em] text-brand-ice/62">{{ post.publishedAt }}</p>
                </div>
            </section>

            <section class="mx-auto max-w-3xl px-6 py-16">
                <div class="space-y-6 text-lg leading-8 text-brand-night/78">
                    <p v-for="paragraph in paragraphs" :key="paragraph">{{ paragraph }}</p>
                </div>
            </section>
        </article>

        <section v-if="relatedPosts.length" class="bg-brand-ice py-16">
            <div class="mx-auto max-w-6xl px-6">
                <h2 class="text-3xl font-semibold text-brand-night">{{ copy.related }}</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <article v-for="relatedPost in relatedPosts" :key="relatedPost.id" class="dynamic-surface border border-brand-blue/20 bg-white p-6 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.22em] text-brand-blue">{{ localized(relatedPost.category) }}</p>
                        <h3 class="mt-3 text-lg font-semibold text-brand-night">{{ localized(relatedPost.title) }}</h3>
                        <Link :href="route('blog.show', relatedPost.slug)" class="mt-5 inline-flex text-sm font-semibold text-brand-blue">
                            {{ copy.read }}
                        </Link>
                    </article>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
