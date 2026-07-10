<script setup>
import Navigation from '@/Components/Navigation.vue';
import { choose } from '@/i18n';

const copy = choose({
  fr: {
    footer: 'Tous droits reserves.',
  },
  en: {
    footer: 'All rights reserved.',
  },
});
</script>

<template>
  <div>
    <Navigation />

    <main class="min-h-screen bg-gray-100">
      <div class="mx-auto max-w-7xl px-4 py-8">
        <slot />
      </div>
    </main>

    <footer class="border-t bg-white">
      <div class="mx-auto max-w-7xl px-4 py-6 text-center text-sm text-gray-500">
        © {{ new Date().getFullYear() }} Andemia. {{ copy.footer }}
      </div>
    </footer>
  </div>
</template>
