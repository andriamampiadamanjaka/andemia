<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    partner: {
        type: Object,
        default: null,
    },
});

const isEdit = !!props.partner;

const form = useForm({
    name: props.partner?.name ?? '',
    website_url: props.partner?.website_url ?? '',
    logo: null,
    sort_order: props.partner?.sort_order ?? 0,
    is_active: props.partner?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.transform((data) => ({ ...data, _method: 'patch' }))
            .post(route('admin.partners.update', props.partner.id), {
                forceFormData: true,
            });
        return;
    }

    form.post(route('admin.partners.store'), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="isEdit ? 'Modifier partenaire' : 'Nouveau partenaire'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ isEdit ? 'Modifier partenaire' : 'Nouveau partenaire' }}</h2>
                <Link :href="route('admin.partners.index')" class="text-sm font-medium text-gray-600 underline">Retour</Link>
            </div>
        </template>

        <div class="py-10">
            <form class="mx-auto max-w-3xl space-y-6 bg-white p-6 shadow sm:rounded-lg" @submit.prevent="submit">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nom du partenaire</label>
                    <input v-model="form.name" class="mt-1 w-full rounded-md border-gray-300" />
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Lien du partenaire</label>
                    <input v-model="form.website_url" type="url" placeholder="https://example.com" class="mt-1 w-full rounded-md border-gray-300" />
                    <InputError class="mt-2" :message="form.errors.website_url" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Logo</label>
                    <input type="file" accept="image/*,.jpg,.jpeg,.png,.webp,.gif,.svg,.avif" class="mt-1 block w-full text-sm text-gray-700" @input="form.logo = $event.target.files[0]" />
                    <InputError class="mt-2" :message="form.errors.logo" />
                    <div v-if="partner?.logo_url" class="mt-4 rounded-md border border-gray-100 bg-gray-50 p-4">
                        <p class="mb-3 text-sm text-gray-500">Logo actuel conserve si aucun nouveau fichier n est choisi.</p>
                        <img :src="partner.logo_url" :alt="partner.name" class="max-h-20 object-contain" />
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
                        Actif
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
