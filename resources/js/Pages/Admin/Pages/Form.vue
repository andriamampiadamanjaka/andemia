<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    pageContent: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    title_fr: props.pageContent.title_fr ?? props.pageContent.title_en ?? '',
    title_en: props.pageContent.title_en ?? props.pageContent.title_fr ?? '',
    text_fr: props.pageContent.text_fr ?? props.pageContent.text_en ?? '',
    text_en: props.pageContent.text_en ?? props.pageContent.text_fr ?? '',
    image_path: props.pageContent.image_path ?? '',
    is_published: props.pageContent.is_published ?? true,
});

const submit = () => {
    form.patch(route('admin.pages.update', props.pageContent.key));
};
</script>

<template>
    <Head :title="`Modifier ${pageContent.key}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Modifier {{ pageContent.key }}</h2>
                <Link :href="route('admin.pages.index')" class="text-sm font-medium text-gray-600 underline">Retour</Link>
            </div>
        </template>

        <div class="py-10">
            <form class="mx-auto max-w-4xl space-y-6 bg-white p-6 shadow sm:rounded-lg" @submit.prevent="submit">
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Titre FR</label>
                        <input v-model="form.title_fr" class="mt-1 w-full rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.title_fr" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title EN</label>
                        <input v-model="form.title_en" class="mt-1 w-full rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.title_en" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Image path</label>
                        <input v-model="form.image_path" placeholder="/images/landscape-poster.jpg" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Texte FR</label>
                        <textarea v-model="form.text_fr" rows="8" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Text EN</label>
                        <textarea v-model="form.text_en" rows="8" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input v-model="form.is_published" type="checkbox" class="rounded border-gray-300" />
                    Publiee
                </label>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-md bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700" :disabled="form.processing">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
