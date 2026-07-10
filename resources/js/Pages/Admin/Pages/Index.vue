<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    pages: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Pages" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Pages</h2>
                <p class="mt-1 text-sm text-gray-500">Gestion des contenus Destination et Classic Madagascar.</p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid gap-5 md:grid-cols-2">
                    <article v-for="page in pages" :key="page.id" class="bg-white p-6 shadow sm:rounded-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-gray-400">{{ page.key }}</p>
                                <h3 class="mt-3 text-xl font-semibold text-gray-900">{{ page.title_en || page.title_fr }}</h3>
                                <p class="mt-2 line-clamp-3 text-sm text-gray-600">{{ page.text_en || page.text_fr }}</p>
                                <span class="mt-4 inline-flex rounded-full px-3 py-1 text-xs font-semibold" :class="page.is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'">
                                    {{ page.is_published ? 'Publiee' : 'Masquee' }}
                                </span>
                            </div>
                            <Link :href="route('admin.pages.edit', page.key)" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Modifier
                            </Link>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
