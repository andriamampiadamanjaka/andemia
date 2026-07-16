<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    users: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({});

const destroy = (userId) => {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce profil ?')) {
        form.delete(route('admin.profiles.destroy', userId));
    }
};

const getProfileLabel = (profileType) => {
    return profileType === 'admin' ? 'Admin' : 'Éditeur';
};

const getProfileBadgeColor = (profileType) => {
    return profileType === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800';
};
</script>

<template>
    <Head title="Gestion des profils" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Gestion des profils</h2>
                    <p class="mt-1 text-sm text-gray-500">Créez et gérez les profils admin et éditeur.</p>
                </div>
                <Link :href="route('admin.profiles.create')" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Créer un profil
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="w-full">
                        <thead class="border-b border-gray-200 bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nom</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Profil</th>
                                <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ user.name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ user.email }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span :class="['rounded-full px-3 py-1 text-xs font-semibold', getProfileBadgeColor(user.profile_type)]">
                                        {{ getProfileLabel(user.profile_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <Link :href="route('admin.profiles.edit', user.id)" class="text-slate-700 underline hover:text-slate-900">
                                        Éditer
                                    </Link>
                                    <button @click="destroy(user.id)" class="ms-4 text-red-600 underline hover:text-red-900">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div v-if="users.length === 0" class="px-6 py-8 text-center text-gray-500">
                        Aucun profil trouvé.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
