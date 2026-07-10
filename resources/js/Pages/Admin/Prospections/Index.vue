<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import formatDate from '@/utils/formatDate';

defineProps({
    prospections: {
        type: Array,
        default: () => [],
    },
});

const showClientModal = ref(false);
const clientModalProspection = ref(null);

const toggleContacted = (prospection) => {
    router.patch(route('admin.prospections.contacted', prospection.id));
};

const destroyProspection = (prospection) => {
    if (confirm(`Supprimer la prospection de "${prospection.full_name}" ?`)) {
        router.delete(route('admin.prospections.destroy', prospection.id));
    }
};

const transformToClient = (prospection) => {
    clientModalProspection.value = prospection;
    showClientModal.value = true;
};

const closeClientModal = () => {
    showClientModal.value = false;
    clientModalProspection.value = null;
};
</script>

<template>
    <Head title="Prospection" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Prospection</h2>
                <p class="mt-1 text-sm text-gray-500">Contacts qualifies depuis les messages lus.</p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="prospections.length === 0" class="bg-white p-8 text-center shadow sm:rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900">Aucune prospection</h3>
                    <p class="mt-2 text-sm text-gray-600">Transformez un message lu en prospection pour le voir ici.</p>
                </div>

                <div v-else class="bg-white shadow sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom complet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telephone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pack</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Personnes</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'envoi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="prospection in prospections" :key="prospection.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ prospection.full_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ prospection.email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ prospection.phone }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ prospection.section || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ prospection.pack || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ prospection.number_of_people || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(prospection.created_at) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex gap-2">
                                            <button
                                                v-if="!prospection.has_been_contacted"
                                                type="button"
                                                class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                                                @click="toggleContacted(prospection)"
                                            >
                                                Marquer contacte
                                            </button>

                                            <button
                                                v-else
                                                type="button"
                                                class="rounded-md border border-emerald-200 px-3 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-50"
                                                @click="transformToClient(prospection)"
                                            >
                                                Transformer en client
                                            </button>

                                            <button
                                                type="button"
                                                class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50"
                                                @click="destroyProspection(prospection)"
                                            >
                                                Supprimer
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <Modal :show="showClientModal" @close="closeClientModal">
                <div class="p-6 text-center flex flex-col items-center justify-center">
                    <h3 class="text-lg font-semibold text-gray-900">Transformer en client</h3>
                    <p class="mt-4 text-sm text-gray-600">Cette fonctionnalité n'est pas disponible.</p>

                    <div class="mt-6">
                        <button @click="closeClientModal" type="button" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Fermer
                        </button>
                    </div>
                </div>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>
