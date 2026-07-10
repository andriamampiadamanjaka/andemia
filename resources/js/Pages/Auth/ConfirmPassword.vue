<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { choose } from '@/i18n';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const copy = choose({
    fr: {
        title: 'Confirmer le mot de passe',
        intro: 'Cette zone est securisee. Veuillez confirmer votre mot de passe avant de continuer.',
        password: 'Mot de passe',
        submit: 'Confirmer',
    },
    en: {
        title: 'Confirm Password',
        intro: 'This is a secure area of the application. Please confirm your password before continuing.',
        password: 'Password',
        submit: 'Confirm',
    },
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <GuestLayout>
        <Head :title="copy.title" />

        <div class="mb-4 text-sm text-gray-600">
            {{ copy.intro }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="password" :value="copy.password" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    autofocus
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 flex justify-end">
                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    {{ copy.submit }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
