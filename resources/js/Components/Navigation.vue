<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { locale, setLocale, choose } from '@/i18n';

const open = ref(false);

const copy = choose({
    fr: {
        menu: 'Ouvrir le menu',
        home: 'Accueil',
        about: 'A propos',
        destination: 'Destination',
        luxury: 'Voyages de luxe',
        classic: 'Madagascar classique',
        blog: 'Blog',
        contact: 'Contact',
        login: 'Connexion',
        register: 'Inscription',
    },
    en: {
        menu: 'Open menu',
        home: 'Home',
        about: 'About us',
        destination: 'Destination',
        luxury: 'Luxury Journeys',
        classic: 'Classic Madagascar',
        blog: 'Blog',
        contact: 'Contact',
        login: 'Login',
        register: 'Register',
    },
});
</script>

<template>
  <nav class="border-b border-slate-200 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex items-center">
          <Link href="/" class="text-xl font-bold text-slate-900"><img src="../../image/Logo_Rs_blanc sf.png" alt="Andemia logo"></Link>
          <div class="hidden sm:ml-10 sm:flex sm:space-x-8">
            <Link href="/" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.home }}</Link>
            <Link href="/about" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.about }}</Link>
            <Link href="/destination" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.destination }}</Link>
            <Link href="/luxury-journeys" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.luxury }}</Link>
            <Link href="/classic-madagascar" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.classic }}</Link>
            <Link href="/blog" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.blog }}</Link>
            <Link href="/contact" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.contact }}</Link>
          </div>
        </div>

        <div class="hidden sm:flex sm:items-center sm:space-x-4">
          <div class="flex overflow-hidden rounded-full border border-slate-200 text-sm font-semibold text-slate-800">
            <button type="button" class="px-3 py-1.5" :class="locale === 'fr' ? 'bg-amber-500 text-white' : ''" @click="setLocale('fr')">FR</button>
            <button type="button" class="px-3 py-1.5" :class="locale === 'en' ? 'bg-amber-500 text-white' : ''" @click="setLocale('en')">EN</button>
          </div>
          <Link href="/login" class="text-sm font-medium text-slate-700 hover:text-slate-900">{{ copy.login }}</Link>
          <Link href="/register" class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100">{{ copy.register }}</Link>
        </div>

        <div class="flex sm:hidden">
          <button @click="open = !open" type="button" class="inline-flex items-center justify-center rounded-md p-2 text-slate-700 hover:bg-slate-100 hover:text-slate-900 focus:outline-none">
            <span class="sr-only">{{ copy.menu }}</span>
            <svg v-if="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg v-else class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div v-show="open" class="border-t border-slate-200 bg-white sm:hidden">
      <div class="space-y-1 px-2 pb-3 pt-2">
        <Link href="/" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.home }}</Link>
        <Link href="/about" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.about }}</Link>
        <Link href="/destination" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.destination }}</Link>
        <Link href="/luxury-journeys" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.luxury }}</Link>
        <Link href="/classic-madagascar" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.classic }}</Link>
        <Link href="/blog" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.blog }}</Link>
        <Link href="/contact" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.contact }}</Link>
        <Link href="/login" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.login }}</Link>
        <Link href="/register" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">{{ copy.register }}</Link>
        <div class="flex w-fit overflow-hidden rounded-full border border-slate-200 text-sm font-semibold text-slate-800">
          <button type="button" class="px-3 py-1.5" :class="locale === 'fr' ? 'bg-amber-500 text-white' : ''" @click="setLocale('fr')">FR</button>
          <button type="button" class="px-3 py-1.5" :class="locale === 'en' ? 'bg-amber-500 text-white' : ''" @click="setLocale('en')">EN</button>
        </div>
      </div>
    </div>
  </nav>
</template>
