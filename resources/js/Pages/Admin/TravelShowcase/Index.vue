<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    pageKey: {
        type: String,
        required: true,
    },
    pageTitle: {
        type: String,
        required: true,
    },
    sections: {
        type: Array,
        default: () => [],
    },
});

const destroySection = (section) => {
    if (confirm(`Supprimer la section "${section.title_en || section.title_fr}" et ses packs ?`)) {
        router.delete(route('admin.travel-showcase.sections.destroy', [props.pageKey, section.id]));
    }
};

const destroyPack = (pack) => {
    if (confirm(`Supprimer le pack "${pack.title_en || pack.title_fr}" ?`)) {
        router.delete(route('admin.travel-showcase.packs.destroy', [props.pageKey, pack.id]));
    }
};
</script>

<template>
    <Head :title="`Admin ${pageTitle}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ pageTitle }}</h2>
                    <p class="mt-1 text-sm text-gray-500">Gestion des sections et packs affiches sur cette page.</p>
                </div>
                <div class="flex gap-3">
                    <Link :href="route('admin.travel-showcase.sections.create', pageKey)" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                        Nouvelle section
                    </Link>
                    <Link :href="route('admin.travel-showcase.packs.create', pageKey)" class="rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                        Nouveau pack
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div v-if="sections.length === 0" class="bg-white p-8 text-center shadow sm:rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900">Aucune section</h3>
                    <p class="mt-2 text-sm text-gray-600">Creez une premiere section pour commencer.</p>
                </div>

                <section v-for="section in sections" :key="section.id" class="bg-white shadow sm:rounded-lg">
                    <div class="border-b border-gray-100 p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-3">
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ section.label_en || section.label_fr }}</span>
                                    <span class="text-sm text-gray-500">Ordre {{ section.sort_order }}</span>
                                    <span class="text-sm" :class="section.is_active ? 'text-emerald-600' : 'text-gray-400'">
                                        {{ section.is_active ? 'Active' : 'Masquee' }}
                                    </span>
                                </div>
                                <h3 class="mt-3 text-xl font-semibold text-gray-900">{{ section.title_en || section.title_fr }}</h3>
                                <p class="mt-1 text-sm text-gray-600">{{ section.intro_en || section.intro_fr }}</p>
                                <p class="mt-2 text-xs text-gray-400">{{ section.packs_count }} pack(s)</p>
                            </div>
                            <div class="flex gap-2">
                                <Link :href="route('admin.travel-showcase.sections.edit', [pageKey, section.id])" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Modifier
                                </Link>
                                <button type="button" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50" @click="destroySection(section)">
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <article v-for="pack in section.packs" :key="pack.id" class="flex flex-col gap-4 p-6 md:flex-row md:items-center md:justify-between">
                            <div class="flex gap-4">
                                <div class="h-20 w-28 shrink-0 overflow-hidden rounded-md bg-gray-100">
                                    <video v-if="pack.media_type === 'video' && pack.media_url" :src="pack.media_url" class="h-full w-full object-cover" muted />
                                    <img v-else-if="pack.media_url" :src="pack.media_url" :alt="pack.title_en || pack.title_fr" class="h-full w-full object-cover" />
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-semibold text-gray-900">{{ pack.title_en || pack.title_fr }}</h4>
                                        <span class="text-xs text-gray-500">{{ pack.theme_en || pack.theme_fr }}</span>
                                        <span class="text-xs text-gray-500">Ordre {{ pack.sort_order }}</span>
                                        <span class="text-xs" :class="pack.is_active ? 'text-emerald-600' : 'text-gray-400'">
                                            {{ pack.is_active ? 'Actif' : 'Masque' }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600">{{ pack.subtitle_en || pack.subtitle_fr }}</p>
                                    <p class="mt-1 text-xs text-gray-500">{{ [pack.price_en || pack.price_fr, pack.duration_en || pack.duration_fr, pack.group_size_en || pack.group_size_fr].filter(Boolean).join(' - ') }}</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Link :href="route('admin.travel-showcase.packs.edit', [pageKey, pack.id])" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Modifier
                                </Link>
                                <button type="button" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50" @click="destroyPack(pack)">
                                    Supprimer
                                </button>
                            </div>
                        </article>
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
