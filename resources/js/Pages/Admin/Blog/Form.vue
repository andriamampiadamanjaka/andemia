<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    post: {
        type: Object,
        default: null,
    },
});

const isEdit = !!props.post;

const form = useForm({
    title_fr: props.post?.title_fr ?? props.post?.title_en ?? '',
    title_en: props.post?.title_en ?? props.post?.title_fr ?? '',
    slug: props.post?.slug ?? '',
    excerpt_fr: props.post?.excerpt_fr ?? props.post?.excerpt_en ?? '',
    excerpt_en: props.post?.excerpt_en ?? props.post?.excerpt_fr ?? '',
    body_fr: props.post?.body_fr ?? props.post?.body_en ?? '',
    body_en: props.post?.body_en ?? props.post?.body_fr ?? '',
    category_fr: props.post?.category_fr ?? props.post?.category_en ?? '',
    category_en: props.post?.category_en ?? props.post?.category_fr ?? '',
    image_path: props.post?.image_path ?? '',
    is_published: props.post?.is_published ?? true,
    published_at: props.post?.published_at ? props.post.published_at.slice(0, 16) : '',
});

const submit = () => {
    if (isEdit) {
        form.patch(route('admin.blog.update', props.post.slug));
        return;
    }

    form.post(route('admin.blog.store'));
};
</script>

<template>
    <Head :title="isEdit ? 'Modifier article' : 'Nouvel article'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ isEdit ? 'Modifier article' : 'Nouvel article' }}</h2>
                <Link :href="route('admin.blog.index')" class="text-sm font-medium text-gray-600 underline">Retour</Link>
            </div>
        </template>

        <div class="py-10">
            <form class="mx-auto max-w-5xl space-y-8 bg-white p-6 shadow sm:rounded-lg" @submit.prevent="submit">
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
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slug</label>
                        <input v-model="form.slug" placeholder="genere automatiquement si vide" class="mt-1 w-full rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Image path</label>
                        <input v-model="form.image_path" placeholder="/images/landscape-poster.jpg" class="mt-1 w-full rounded-md border-gray-300" />
                        <InputError class="mt-2" :message="form.errors.image_path" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Categorie FR</label>
                        <input v-model="form.category_fr" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category EN</label>
                        <input v-model="form.category_en" class="mt-1 w-full rounded-md border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Extrait FR</label>
                        <textarea v-model="form.excerpt_fr" rows="4" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Excerpt EN</label>
                        <textarea v-model="form.excerpt_en" rows="4" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contenu FR</label>
                        <textarea v-model="form.body_fr" rows="12" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Body EN</label>
                        <textarea v-model="form.body_en" rows="12" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input v-model="form.is_published" type="checkbox" class="rounded border-gray-300" />
                        Publie
                    </label>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date de publication</label>
                        <input v-model="form.published_at" type="datetime-local" class="mt-1 rounded-md border-gray-300" />
                    </div>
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
