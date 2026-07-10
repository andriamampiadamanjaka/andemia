<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { choose } from '@/i18n';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const copy = choose({
    fr: {
        title: 'Mot de passe oublie',
        intro: 'Mot de passe oublie ? Aucun probleme. Indiquez votre adresse email et nous vous enverrons un lien pour choisir un nouveau mot de passe.',
        submit: 'Envoyer le lien de reinitialisation',
    },
    en: {
        title: 'Forgot Password',
        intro: 'Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.',
        submit: 'Email Password Reset Link',
    },
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head :title="copy.title" />

        <div class="mb-4 text-sm text-gray-600">
            {{ copy.intro }}
        </div>

        <div
            v-if="status"
            class="mb-4 text-sm font-medium text-green-600"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4 flex items-center justify-end">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    {{ copy.submit }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
