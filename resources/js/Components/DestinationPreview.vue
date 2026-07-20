<script setup>
import { computed, ref, watchEffect } from 'vue';
const props = defineProps({
    sections: { type: Array, default: () => [] },
});

const sections = computed(() => props.sections || []);
const selected = ref(null);

watchEffect(() => {
    if (!selected.value && sections.value.length) {
        selected.value = sections.value[0].id;
    }
});

const packHref = (pack) => {
    try {
        // `route` is provided by Ziggy in most setups; fall back to a static path if missing
        if (typeof route === 'function') {
            return route('destination') + `#pack-${pack.id}`;
        }
    } catch (e) {
        // ignore
    }

    return `/destination#pack-${pack.id}`;
};

const selectRegion = (id) => {
    selected.value = id;
};

const currentRegion = computed(() =>
    sections.value.find((s) => s.id === selected.value) || sections.value[0] || { packs: [] },
);
</script>

<template>
    <section class="mx-auto max-w-6xl px-6 py-16">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-brand-night">Nos destinations</h2>
            <div>
                <select @change="selectRegion($event.target.value)" class="rounded-md border px-3 py-2">
                    <option v-for="region in sections" :key="region.id" :value="region.id">{{ region.label }}</option>
                </select>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <template v-if="currentRegion.packs.length">
                <article v-for="pack in currentRegion.packs" :key="pack.id" class="overflow-hidden rounded-lg border border-brand-blue/15 bg-white p-4 shadow-sm">
                    <a :href="packHref(pack)" class="block">
                        <div class="h-40 w-full bg-gray-100 mb-4 flex items-center justify-center">
                            <!-- optional image placeholder -->
                            <span class="text-sm text-gray-500">Image</span>
                        </div>
                        <h3 class="text-lg font-semibold text-brand-night">{{ pack.title }}</h3>
                        <p class="mt-1 text-sm text-brand-night/70">{{ pack.subtitle }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span v-for="m in pack.meta" :key="m" class="text-xs uppercase tracking-[0.14em] text-brand-blue">{{ m }}</span>
                        </div>
                    </a>
                </article>
            </template>
            <div v-else class="rounded-xl border border-brand-blue/15 bg-white p-8 text-center text-brand-night/75 shadow-sm">
                <p class="text-base font-medium">Aucune destination disponible pour cette région.</p>
            </div>
        </div>
    </section>
</template>
