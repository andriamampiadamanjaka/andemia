<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: {
        type: Object,
        required: true,
    },
    topPages: {
        type: Array,
        default: () => [],
    },
    recentMessages: {
        type: Array,
        default: () => [],
    },
});

const formatNumber = (value) => new Intl.NumberFormat('fr-FR').format(value ?? 0);

const shortMessage = (value) => {
    if (!value) return '';

    return value.length > 120 ? `${value.slice(0, 120)}...` : value;
};
</script>

<template>
    <Head title="Tableau de bord" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Tableau de bord</h2>
                    <p class="mt-1 text-sm text-gray-500">Statistiques des visites et messages du site.</p>
                </div>
                <Link :href="route('admin.messages.index')" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Voir les messages
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <article class="rounded-lg bg-white p-6 shadow">
                        <p class="text-sm font-medium text-gray-500">Visites totales</p>
                        <p class="mt-3 text-4xl font-semibold text-gray-900">{{ formatNumber(stats.totalVisits) }}</p>
                    </article>

                    <article class="rounded-lg bg-white p-6 shadow">
                        <p class="text-sm font-medium text-gray-500">Visiteurs uniques</p>
                        <p class="mt-3 text-4xl font-semibold text-gray-900">{{ formatNumber(stats.uniqueVisitors) }}</p>
                    </article>

                    <article class="rounded-lg bg-white p-6 shadow">
                        <p class="text-sm font-medium text-gray-500">Visites aujourd hui</p>
                        <p class="mt-3 text-4xl font-semibold text-gray-900">{{ formatNumber(stats.todayVisits) }}</p>
                        <p class="mt-2 text-sm text-gray-500">{{ formatNumber(stats.todayUniqueVisitors) }} visiteur(s) unique(s)</p>
                    </article>

                    <article class="rounded-lg bg-white p-6 shadow">
                        <p class="text-sm font-medium text-gray-500">Messages recus</p>
                        <p class="mt-3 text-4xl font-semibold text-gray-900">{{ formatNumber(stats.totalMessages) }}</p>
                    </article>

                    <article class="rounded-lg bg-white p-6 shadow">
                        <p class="text-sm font-medium text-gray-500">Messages non lus</p>
                        <p class="mt-3 text-4xl font-semibold" :class="stats.unreadMessages > 0 ? 'text-amber-600' : 'text-gray-900'">
                            {{ formatNumber(stats.unreadMessages) }}
                        </p>
                    </article>
                </div>

                <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
                    <section class="rounded-lg bg-white p-6 shadow">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Pages les plus visitees</h3>
                                <p class="mt-1 text-sm text-gray-500">Classement par nombre de vues.</p>
                            </div>
                        </div>

                        <div v-if="topPages.length" class="mt-6 space-y-4">
                            <div v-for="page in topPages" :key="page.path" class="flex items-center justify-between gap-4 border-b border-gray-100 pb-3 last:border-b-0 last:pb-0">
                                <span class="text-sm font-medium text-gray-700">{{ page.path }}</span>
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ formatNumber(page.visits) }}</span>
                            </div>
                        </div>

                        <p v-else class="mt-6 rounded-md bg-gray-50 p-4 text-sm text-gray-500">Aucune visite enregistree pour le moment.</p>
                    </section>

                    <section class="rounded-lg bg-white p-6 shadow">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Derniers messages</h3>
                                <p class="mt-1 text-sm text-gray-500">Demandes recentes depuis le formulaire de contact.</p>
                            </div>
                            <Link :href="route('admin.messages.index')" class="text-sm font-semibold text-slate-700 underline">
                                Tout voir
                            </Link>
                        </div>

                        <div v-if="recentMessages.length" class="mt-6 divide-y divide-gray-100">
                            <article v-for="message in recentMessages" :key="message.id" class="py-4 first:pt-0 last:pb-0">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">{{ message.full_name }}</h4>
                                        <p class="mt-1 text-sm text-gray-500">{{ message.email }}</p>
                                    </div>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="message.read_at ? 'bg-gray-100 text-gray-500' : 'bg-amber-100 text-amber-700'">
                                        {{ message.read_at ? 'Lu' : 'Nouveau' }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">{{ [message.section, message.pack].filter(Boolean).join(' - ') || 'Aucun pack selectionne' }}</p>
                                <p class="mt-3 text-sm leading-6 text-gray-700">{{ shortMessage(message.message) }}</p>
                            </article>
                        </div>

                        <p v-else class="mt-6 rounded-md bg-gray-50 p-4 text-sm text-gray-500">Aucun message recu pour le moment.</p>
                    </section>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
