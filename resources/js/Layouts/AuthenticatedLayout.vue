<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { choose } from '@/i18n';
import { Link } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const copy = choose({
    fr: {
        dashboard: 'Tableau de bord',
        luxury: 'Luxury Journeys',
        destination: 'Destination',
        classic: 'Classic Madagascar',
        blog: 'Blog',
        messages: 'Messages',
        prospection: 'Prospection',
        partners: 'Partenaires',
        pages: 'Pages',
        profiles: 'Profils',
        profile: 'Profil',
        logout: 'Se deconnecter',
    },
    en: {
        dashboard: 'Dashboard',
        luxury: 'Luxury Journeys',
        destination: 'Destination',
        classic: 'Classic Madagascar',
        blog: 'Blog',
        messages: 'Messages',
        prospection: 'Prospection',
        partners: 'Partners',
        pages: 'Pages',
        profiles: 'Profiles',
        profile: 'Profile',
        logout: 'Log Out',
    },
});
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav
                class="border-b border-gray-100 bg-white"
            >
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('admin.dashboard')">
                                    <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800"
                                    />
                                </Link>
                            </div>

                            <!-- Navigation Links -->
                            <div
                                class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex"
                            >
                                <NavLink
                                    :href="route('admin.dashboard')"
                                    :active="route().current('admin.dashboard')"
                                >
                                    {{ copy.dashboard }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.luxury-journeys.index')"
                                    :active="route().current('admin.luxury-journeys.*')"
                                >
                                    {{ copy.luxury }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.travel-showcase.index', 'destination')"
                                    :active="route().current('admin.travel-showcase.*') && route().params.page === 'destination'"
                                >
                                    {{ copy.destination }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.travel-showcase.index', 'classic-madagascar')"
                                    :active="route().current('admin.travel-showcase.*') && route().params.page === 'classic-madagascar'"
                                >
                                    {{ copy.classic }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.blog.index')"
                                    :active="route().current('admin.blog.*')"
                                >
                                    {{ copy.blog }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.messages.index')"
                                    :active="route().current('admin.messages.*')"
                                >
                                    {{ copy.messages }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.prospections.index')"
                                    :active="route().current('admin.prospections.*')"
                                >
                                    {{ copy.prospection }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.partners.index')"
                                    :active="route().current('admin.partners.*')"
                                >
                                    {{ copy.partners }}
                                </NavLink>
                                <NavLink
                                    :href="route('admin.pages.index')"
                                    :active="route().current('admin.pages.*')"
                                >
                                    {{ copy.pages }}
                                </NavLink>
                                <NavLink
                                    v-if="$page.props.auth.user.profile_type === 'admin'"
                                    :href="route('admin.profiles.index')"
                                    :active="route().current('admin.profiles.*')"
                                >
                                    {{ copy.profiles }}
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                            >
                                                {{ $page.props.auth.user.name }}

                                                <svg
                                                    class="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            {{ copy.profile }}
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            {{ copy.logout }}
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="
                                    showingNavigationDropdown =
                                        !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                            >
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex':
                                                !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex':
                                                showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <Transition name="menu-drop">
                <div
                    v-if="showingNavigationDropdown"
                    class="sm:hidden"
                >
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            :href="route('admin.dashboard')"
                            :active="route().current('admin.dashboard')"
                        >
                            {{ copy.dashboard }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.luxury-journeys.index')"
                            :active="route().current('admin.luxury-journeys.*')"
                        >
                            {{ copy.luxury }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.travel-showcase.index', 'destination')"
                            :active="route().current('admin.travel-showcase.*') && route().params.page === 'destination'"
                        >
                            {{ copy.destination }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.travel-showcase.index', 'classic-madagascar')"
                            :active="route().current('admin.travel-showcase.*') && route().params.page === 'classic-madagascar'"
                        >
                            {{ copy.classic }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.blog.index')"
                            :active="route().current('admin.blog.*')"
                        >
                            {{ copy.blog }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.messages.index')"
                            :active="route().current('admin.messages.*')"
                        >
                            {{ copy.messages }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.prospections.index')"
                            :active="route().current('admin.prospections.*')"
                        >
                            {{ copy.prospection }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.partners.index')"
                            :active="route().current('admin.partners.*')"
                        >
                            {{ copy.partners }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            :href="route('admin.pages.index')"
                            :active="route().current('admin.pages.*')"
                        >
                            {{ copy.pages }}
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="$page.props.auth.user.profile_type === 'admin'"
                            :href="route('admin.profiles.index')"
                            :active="route().current('admin.profiles.*')"
                        >
                            {{ copy.profiles }}
                        </ResponsiveNavLink>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div
                        class="border-t border-gray-200 pb-1 pt-4"
                    >
                        <div class="px-4">
                            <div
                                class="text-base font-medium text-gray-800"
                            >
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user.email }}
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">
                                {{ copy.profile }}
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                {{ copy.logout }}
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
                </Transition>
            </nav>

            <!-- Page Heading -->
            <header
                class="bg-white shadow"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="page-flow">
                <slot />
            </main>
        </div>
    </div>
</template>
