<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    pageKey: {
        type: String,
        required: true,
    },
    pageTitle: {
        type: String,
        required: true,
    },
    section: {
        type: Object,
        default: null,
    },
});

const isEdit = !!props.section;

const form = useForm({
    label_fr: props.section?.label_fr ?? props.section?.label_en ?? '',
    label_en: props.section?.label_en ?? props.section?.label_fr ?? '',
    title_fr: props.section?.title_fr ?? props.section?.title_en ?? '',
    title_en: props.section?.title_en ?? props.section?.title_fr ?? '',
    intro_fr: props.section?.intro_fr ?? props.section?.intro_en ?? '',
    intro_en: props.section?.intro_en ?? props.section?.intro_fr ?? '',
    sort_order: props.section?.sort_order ?? 0,
    is_active: props.section?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.patch(route('admin.travel-showcase.sections.update', [props.pageKey, props.section.id]));
        return;
    }

    form.post(route('admin.travel-showcase.sections.store', props.pageKey));
};
</script>

<template>
    <Head :title="isEdit ? 'Modifier section' : 'Nouvelle section'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ isEdit ? 'Modifier section' : 'Nouvelle section' }} - {{ pageTitle }}</h2>
                <Link :href="route('admin.travel-showcase.index', pageKey)" class="text-sm font-medium text-gray-600 underline">Retour</Link>
            </div>
        </template>

        <div class="py-10">
            <form class="mx-auto max-w-4xl space-y-6 bg-white p-6 shadow sm:rounded-lg" @submit.prevent="submit">
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Label FR</label>
                        <input v-model="form.label_fr" class="mt-1 w-full rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.label_fr" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Label EN</label>
                        <input v-model="form.label_en" class="mt-1 w-full rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.label_en" />
                    </div>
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
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Intro FR</label>
                        <textarea v-model="form.intro_fr" rows="4" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                        <InputError class="mt-2" :message="form.errors.intro_fr" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Intro EN</label>
                        <textarea v-model="form.intro_en" rows="4" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                        <InputError class="mt-2" :message="form.errors.intro_en" />
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ordre</label>
                        <input v-model.number="form.sort_order" type="number" min="0" class="mt-1 w-32 rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.sort_order" />
                    </div>
                    <label class="flex items-center gap-2 pt-6 text-sm text-gray-700">
                        <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300" />
                        Active
                    </label>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-md bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700" :disabled="form.processing">
                        {{ isEdit ? 'Enregistrer' : 'Creer' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
