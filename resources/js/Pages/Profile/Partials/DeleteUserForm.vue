<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { choose } from '@/i18n';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const copy = choose({
    fr: {
        title: 'Supprimer le compte',
        intro: 'Une fois votre compte supprime, toutes ses ressources et donnees seront definitivement supprimees. Avant de supprimer votre compte, telechargez les donnees que vous souhaitez conserver.',
        confirmTitle: 'Voulez-vous vraiment supprimer votre compte ?',
        confirmText: 'Une fois votre compte supprime, toutes ses ressources et donnees seront definitivement supprimees. Saisissez votre mot de passe pour confirmer la suppression permanente.',
        password: 'Mot de passe',
        cancel: 'Annuler',
        delete: 'Supprimer le compte',
    },
    en: {
        title: 'Delete Account',
        intro: 'Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.',
        confirmTitle: 'Are you sure you want to delete your account?',
        confirmText: 'Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.',
        password: 'Password',
        cancel: 'Cancel',
        delete: 'Delete Account',
    },
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                {{ copy.title }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ copy.intro }}
            </p>
        </header>

        <DangerButton @click="confirmUserDeletion">{{ copy.delete }}</DangerButton>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6">
                <h2
                    class="text-lg font-medium text-gray-900"
                >
                    {{ copy.confirmTitle }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ copy.confirmText }}
                </p>

                <div class="mt-6">
                    <InputLabel
                        for="password"
                        :value="copy.password"
                        class="sr-only"
                    />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-3/4"
                        :placeholder="copy.password"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal">
                        {{ copy.cancel }}
                    </SecondaryButton>

                    <DangerButton
                        class="ms-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        {{ copy.delete }}
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
