<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    user: {
        type: Object,
        default: null,
    },
});

const isEditing = ref(!!props.user?.id);

const form = useForm({
    name: props.user?.name || '',
    email: props.user?.email || '',
    password: '',
    password_confirmation: '',
    profile_type: props.user?.profile_type || 'editor',
});

const submit = () => {
    if (isEditing.value) {
        form.patch(route('admin.profiles.update', props.user.id), {
            onSuccess: () => {
                form.reset();
            },
        });
    } else {
        form.post(route('admin.profiles.store'), {
            onSuccess: () => {
                form.reset();
            },
        });
    }
};
</script>

<template>
    <Head :title="isEditing ? 'Éditer un profil' : 'Créer un profil'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ isEditing ? 'Éditer le profil' : 'Créer un nouveau profil' }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ isEditing ? 'Mettez à jour les informations du profil.' : 'Créez un nouveau profil admin ou éditeur.' }}
                    </p>
                </div>
                <Link :href="route('admin.profiles.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-300">
                    Retour
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="space-y-6 rounded-lg bg-white p-6 shadow">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500 sm:text-sm"
                                :class="{ 'border-red-500': form.errors.name }"
                            />
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500 sm:text-sm"
                                :class="{ 'border-red-500': form.errors.email }"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Mot de passe {{ isEditing ? '(laissez vide pour garder le mot de passe actuel)' : '' }}
                            </label>
                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500 sm:text-sm"
                                :class="{ 'border-red-500': form.errors.password }"
                            />
                            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                Confirmer le mot de passe
                            </label>
                            <input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500 sm:text-sm"
                                :class="{ 'border-red-500': form.errors.password_confirmation }"
                            />
                            <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
                        </div>

                        <div>
                            <label for="profile_type" class="block text-sm font-medium text-gray-700">Type de profil</label>
                            <select
                                id="profile_type"
                                v-model="form.profile_type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500 sm:text-sm"
                                :class="{ 'border-red-500': form.errors.profile_type }"
                            >
                                <option value="editor">Éditeur</option>
                                <option value="admin">Admin</option>
                            </select>
                            <p v-if="form.errors.profile_type" class="mt-1 text-sm text-red-600">{{ form.errors.profile_type }}</p>
                            <p class="mt-2 text-sm text-gray-500">
                                Les admins peuvent créer et gérer d'autres profils. Les éditeurs ne peuvent éditer que le contenu.
                            </p>
                        </div>

                        <div class="flex gap-4">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-md bg-slate-900 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700 disabled:opacity-50"
                            >
                                {{ isEditing ? 'Mettre à jour' : 'Créer le profil' }}
                            </button>
                            <Link :href="route('admin.profiles.index')" class="flex items-center rounded-md border border-gray-300 bg-white px-6 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-50">
                                Annuler
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
