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
    pack: {
        type: Object,
        default: null,
    },
    sections: {
        type: Array,
        default: () => [],
    },
});

const isEdit = !!props.pack;
const lines = (value) => Array.isArray(value) ? value.join('\n') : '';

const form = useForm({
    travel_showcase_section_id: props.pack?.travel_showcase_section_id ?? props.sections[0]?.id ?? '',
    title_fr: props.pack?.title_fr ?? '',
    title_en: props.pack?.title_en ?? '',
    price_fr: props.pack?.price_fr ?? '',
    price_en: props.pack?.price_en ?? '',
    duration_fr: props.pack?.duration_fr ?? '',
    duration_en: props.pack?.duration_en ?? '',
    group_size_fr: props.pack?.group_size_fr ?? '',
    group_size_en: props.pack?.group_size_en ?? '',
    season_fr: props.pack?.season_fr ?? '',
    season_en: props.pack?.season_en ?? '',
    theme_fr: props.pack?.theme_fr ?? '',
    theme_en: props.pack?.theme_en ?? '',
    subtitle_fr: props.pack?.subtitle_fr ?? '',
    subtitle_en: props.pack?.subtitle_en ?? '',
    description_fr: props.pack?.description_fr ?? '',
    description_en: props.pack?.description_en ?? '',
    highlights_fr: lines(props.pack?.highlights_fr),
    highlights_en: lines(props.pack?.highlights_en),
    itinerary_fr: lines(props.pack?.itinerary_fr),
    itinerary_en: lines(props.pack?.itinerary_en),
    media: null,
    sort_order: props.pack?.sort_order ?? 0,
    is_active: props.pack?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.transform((data) => ({ ...data, _method: 'patch' }))
            .post(route('admin.travel-showcase.packs.update', [props.pageKey, props.pack.id]), {
                forceFormData: true,
            });
        return;
    }

    form.post(route('admin.travel-showcase.packs.store', props.pageKey), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="isEdit ? 'Modifier pack' : 'Nouveau pack'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ isEdit ? 'Modifier pack' : 'Nouveau pack' }} - {{ pageTitle }}</h2>
                <Link :href="route('admin.travel-showcase.index', pageKey)" class="text-sm font-medium text-gray-600 underline">Retour</Link>
            </div>
        </template>

        <div class="py-10">
            <form class="mx-auto max-w-5xl space-y-8 bg-white p-6 shadow sm:rounded-lg" @submit.prevent="submit">
                <div v-if="sections.length === 0" class="rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Creez d abord une section avant d ajouter un pack.
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Section</label>
                        <select v-model="form.travel_showcase_section_id" class="mt-1 w-full rounded-md border-gray-300">
                            <option v-for="section in sections" :key="section.id" :value="section.id">
                                {{ section.label_fr }} - {{ section.title_fr }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.travel_showcase_section_id" />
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
                        <label class="block text-sm font-medium text-gray-700">Prix FR</label>
                        <input v-model="form.price_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Price EN</label>
                        <input v-model="form.price_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duree FR</label>
                        <input v-model="form.duration_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration EN</label>
                        <input v-model="form.duration_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Groupe FR</label>
                        <input v-model="form.group_size_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Group EN</label>
                        <input v-model="form.group_size_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Saison FR</label>
                        <input v-model="form.season_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Season EN</label>
                        <input v-model="form.season_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Theme FR</label>
                        <input v-model="form.theme_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Theme EN</label>
                        <input v-model="form.theme_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sous-titre FR</label>
                        <input v-model="form.subtitle_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Subtitle EN</label>
                        <input v-model="form.subtitle_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description FR</label>
                        <textarea v-model="form.description_fr" rows="4" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description EN</label>
                        <textarea v-model="form.description_en" rows="4" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Temps forts FR, une ligne par element</label>
                        <textarea v-model="form.highlights_fr" rows="5" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Highlights EN, one line per item</label>
                        <textarea v-model="form.highlights_en" rows="5" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Itineraire FR, une ligne par etape</label>
                        <textarea v-model="form.itinerary_fr" rows="5" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Itinerary EN, one line per step</label>
                        <textarea v-model="form.itinerary_en" rows="5" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Image ou video</label>
                        <input type="file" accept="image/*,video/*,.jpg,.jpeg,.png,.webp,.gif,.svg,.avif,.bmp,.tif,.tiff,.heic,.heif,.ico,.mp4,.webm,.mov,.m4v,.avi,.mkv" class="mt-1 block w-full text-sm text-gray-700" @input="form.media = $event.target.files[0]" />
                        <InputError class="mt-2" :message="form.errors.media" />
                        <p v-if="pack?.media_url" class="mt-2 text-sm text-gray-500">Media actuel conserve si aucun nouveau fichier n est choisi.</p>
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
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-md bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700" :disabled="form.processing || sections.length === 0">
                        {{ isEdit ? 'Enregistrer' : 'Creer' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
