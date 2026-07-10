<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { choose } from '@/i18n';
import { Head } from '@inertiajs/vue3';

const copy = choose({
    fr: {
        title: 'Tableau de bord',
        loggedIn: 'Vous etes connecte !',
    },
    en: {
        title: 'Dashboard',
        loggedIn: "You're logged in!",
    },
});
</script>

<template>
    <Head :title="copy.title" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                {{ copy.title }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        {{ copy.loggedIn }}
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
