<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    partners: {
        type: Array,
        default: () => [],
    },
});

const destroyPartner = (partner) => {
    if (confirm(`Supprimer le partenaire "${partner.name}" ?`)) {
        router.delete(route('admin.partners.destroy', partner.id));
    }
};
</script>

<template>
    <Head title="Partenaires" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Partenaires</h2>
                    <p class="mt-1 text-sm text-gray-500">Gestion des logos affiches dans le footer du site.</p>
                </div>
                <Link :href="route('admin.partners.create')" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Nouveau partenaire
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="partners.length === 0" class="bg-white p-8 text-center shadow sm:rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900">Aucun partenaire</h3>
                    <p class="mt-2 text-sm text-gray-600">Ajoutez un premier logo pour alimenter le footer.</p>
                </div>

                <div v-else class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <article v-for="partner in partners" :key="partner.id" class="bg-white p-6 shadow sm:rounded-lg">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex h-24 items-center justify-center rounded-md border border-gray-100 bg-gray-50 p-4">
                                    <img :src="partner.logo_url" :alt="partner.name" class="max-h-16 max-w-full object-contain" />
                                </div>
                                <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ partner.name }}</h3>
                                <p class="mt-1 truncate text-sm text-gray-500">{{ partner.website_url || 'Aucun lien' }}</p>
                                <div class="mt-3 flex items-center gap-3 text-xs">
                                    <span class="text-gray-500">Ordre {{ partner.sort_order }}</span>
                                    <span :class="partner.is_active ? 'text-emerald-600' : 'text-gray-400'">
                                        {{ partner.is_active ? 'Actif' : 'Masque' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 flex gap-2">
                            <Link :href="route('admin.partners.edit', partner.id)" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Modifier
                            </Link>
                            <button type="button" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50" @click="destroyPartner(partner)">
                                Supprimer
                            </button>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
