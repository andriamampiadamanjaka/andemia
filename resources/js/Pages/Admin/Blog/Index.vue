<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
});

const destroyPost = (post) => {
    if (confirm(`Supprimer l article "${post.title_en || post.title_fr}" ?`)) {
        router.delete(route('admin.blog.destroy', post.slug));
    }
};
</script>

<template>
    <Head title="Admin Blog" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Blog</h2>
                    <p class="mt-1 text-sm text-gray-500">Gestion des articles affiches sur le site.</p>
                </div>
                <Link :href="route('admin.blog.create')" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Nouvel article
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div v-if="posts.length === 0" class="bg-white p-8 text-center shadow sm:rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900">Aucun article</h3>
                    <p class="mt-2 text-sm text-gray-600">Creez le premier article du blog.</p>
                </div>

                <div v-else class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Article</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Categorie</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Statut</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="post in posts" :key="post.id">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-900">{{ post.title_en || post.title_fr }}</p>
                                    <p class="mt-1 text-sm text-gray-500">/{{ post.slug }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ post.category_en || post.category_fr }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="post.is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'">
                                        {{ post.is_published ? 'Publie' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="route('blog.show', post.slug)" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            Voir
                                        </Link>
                                        <Link :href="route('admin.blog.edit', post.slug)" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            Modifier
                                        </Link>
                                        <button type="button" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50" @click="destroyPost(post)">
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
    </AuthenticatedLayout>
</template>
