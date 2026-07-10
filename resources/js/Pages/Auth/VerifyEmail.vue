<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { choose } from '@/i18n';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const copy = choose({
    fr: {
        title: 'Verification email',
        intro: 'Merci pour votre inscription. Avant de commencer, veuillez verifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer. Si vous ne l avez pas recu, nous pouvons vous en envoyer un autre.',
        sent: 'Un nouveau lien de verification a ete envoye a l adresse email fournie lors de l inscription.',
        resend: 'Renvoyer l email de verification',
        logout: 'Se deconnecter',
    },
    en: {
        title: 'Email Verification',
        intro: 'Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you did not receive the email, we will gladly send you another.',
        sent: 'A new verification link has been sent to the email address you provided during registration.',
        resend: 'Resend Verification Email',
        logout: 'Log Out',
    },
});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head :title="copy.title" />

        <div class="mb-4 text-sm text-gray-600">
            {{ copy.intro }}
        </div>

        <div
            class="mb-4 text-sm font-medium text-green-600"
            v-if="verificationLinkSent"
        >
            {{ copy.sent }}
        </div>

        <form @submit.prevent="submit">
            <div class="mt-4 flex items-center justify-between">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    {{ copy.resend }}
                </PrimaryButton>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >{{ copy.logout }}</Link
                >
            </div>
        </form>
    </GuestLayout>
</template>
