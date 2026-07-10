<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import formatDate from '@/utils/formatDate';

defineProps({
    messages: {
        type: Array,
        default: () => [],
    },
});

const markAsRead = (message) => {
    router.patch(route('admin.messages.read', message.id));
};

const transformToProspection = (message) => {
    router.post(route('admin.messages.prospection', message.id));
};

const destroyMessage = (message) => {
    if (confirm(`Supprimer le message de "${message.full_name}" ?`)) {
        router.delete(route('admin.messages.destroy', message.id));
    }
};
</script>

<template>
    <Head title="Messages" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Messages</h2>
                <p class="mt-1 text-sm text-gray-500">Demandes recues depuis le formulaire de contact.</p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-5 sm:px-6 lg:px-8">
                <div v-if="messages.length === 0" class="bg-white p-8 text-center shadow sm:rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900">Aucun message</h3>
                    <p class="mt-2 text-sm text-gray-600">Les nouvelles demandes apparaitront ici.</p>
                </div>

                <article v-for="message in messages" v-else :key="message.id" class="bg-white p-6 shadow sm:rounded-lg">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-lg font-semibold text-gray-900">{{ message.full_name }}</h3>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="message.read_at ? 'bg-gray-100 text-gray-500' : 'bg-amber-100 text-amber-700'">
                                    {{ message.read_at ? 'Lu' : 'Nouveau' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600">{{ message.email }} - {{ message.phone }}</p>
                            <p class="mt-2 text-sm text-gray-500">
                                {{ [message.section, message.pack].filter(Boolean).join(' - ') || 'Aucun pack selectionne' }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button v-if="!message.read_at" type="button" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" @click="markAsRead(message)">
                                Marquer lu
                            </button>
                            <button
                                v-if="!message.prospection"
                                type="button"
                                class="rounded-md border border-emerald-200 px-3 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-50"
                                @click="transformToProspection(message)"
                            >
                                Transformer en prospection
                            </button>
                            <span v-if="message.prospection" class="rounded-md bg-emerald-100 px-3 py-2 text-sm font-medium text-emerald-700">
                                En prospection
                            </span>
                            <button type="button" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50" @click="destroyMessage(message)">
                                Supprimer
                            </button>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4 text-sm text-gray-600 md:grid-cols-3">
                        <p><span class="font-semibold text-gray-900">Personnes:</span> {{ message.number_of_people || '-' }}</p>
                        <p><span class="font-semibold text-gray-900">Arrivee:</span> {{ message.arrival_date || '-' }}</p>
                        <p><span class="font-semibold text-gray-900">Recu:</span> {{ formatDate(message.created_at) }}</p>
                    </div>

                    <p class="mt-5 whitespace-pre-line rounded-md bg-gray-50 p-4 text-sm leading-6 text-gray-700">{{ message.message }}</p>
                </article>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
