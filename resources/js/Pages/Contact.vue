<script setup>
import { computed, ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { choose } from '@/i18n';

const formData = ref({
    fullName: '',
    email: '',
    phone: '',
    section: '',
    pack: '',
    numberOfPeople: '',
    arrivalDate: '',
    message: '',
    agreeToTerms: false,
});

const notification = ref(null);
const notificationType = ref('success');

const showNotification = (message, type = 'success') => {
    notification.value = message;
    notificationType.value = type;
    window.setTimeout(() => {
        notification.value = null;
    }, 5000);
};

const copy = choose({
    fr: {
        heroEyebrow: 'Contact et reservation',
        heroTitle: 'Planifiez votre sejour a Madagascar',
        heroText: 'Contactez-nous pour organiser votre prochain voyage d exception. Notre equipe vous repondra sous 24h.',
        formTitle: 'Demande de reservation',
        labels: {
            fullName: 'Nom complet *',
            email: 'Email *',
            phone: 'Telephone *',
            section: 'Section',
            pack: 'Pack',
            numberOfPeople: 'Nombre de personnes',
            arrivalDate: 'Date d arrivee souhaitee',
            message: 'Message *',
            terms: 'J accepte les conditions de reservation et de collaboration *',
        },
        placeholders: {
            fullName: 'Votre nom',
            email: 'votre@email.com',
            phone: '+261 XX XXX XXXX',
            section: '-- Selectionner une section --',
            pack: '-- Selectionner un pack --',
            numberOfPeople: '2',
            message: 'Details de votre demande, attentes particulieres, etc.',
        },
        submit: 'Envoyer ma demande',
        alerts: {
            required: 'Veuillez remplir tous les champs obligatoires.',
            terms: 'Vous devez accepter les conditions generales.',
            success: 'Votre demande a ete envoyee avec succes. Nous vous recontacterons sous 24h.',
            error: 'Une erreur s est produite. Veuillez reessayer.',
        },
        infoTitle: 'Informations',
        email: 'Email',
        phone: 'Telephone',
        location: 'Localisation',
        responseTitle: 'Delai de reponse',
        responseText: 'Nous vous recontacterons sous 24 heures pour discuter de votre demande.',
        depositTitle: 'Acompte requis',
        depositText: '50% d acompte pour confirmer votre reservation.',
        termsTitle: 'Conditions de reservation et collaboration',
        conditionCards: [
            ['Confirmation de reservation', 'Une reservation est confirmee a la reception ecrite de l acceptation du devis et de l acompte de 50%. Le solde restant est du 30 jours avant l arrivee.'],
            ['Paiement', '50% d acompte pour securiser les reservations. Le solde est regle 30 jours avant l arrivee.'],
            ['Politique d annulation', 'Plus de 30 jours : acompte retenu. 15 a 30 jours : frais possibles. Moins de 15 jours : jusqu a 100% facture.'],
            ['Modifications', 'Les modifications sont possibles selon les disponibilites et les frais supplementaires des fournisseurs.'],
            ['Tarifs', 'Tous les tarifs sont confidentiels et reserves exclusivement a nos partenaires du secteur touristique.'],
            ['Force majeure', 'Aucune partie n est responsable des circonstances independantes de son controle.'],
        ],
        commitmentTitle: 'Notre engagement',
        commitmentText: 'En tant que Destination Management Company 100% malgache, nous nous engageons pour la transparence, la flexibilite, le service exceptionnel et un tourisme responsable.',
        sections: [
            { id: 'section-i', label: 'SECTION I - Packs creatifs et thematiques speciaux' },
            { id: 'section-ii', label: 'SECTION II - THE FASCINATING WORLD SERIE' },
            { id: 'section-iii', label: 'SECTION III - DESTINATIONS SIGNATURE ANDEMIA' },
            { id: 'section-iv', label: 'SECTION IV - GRAND SUD CIRCUIT' },
        ],
        packs: {
            'section-i': ['PACK PHOTOGRAPHE', 'PACK SAFARI SILENCE'],
            'section-ii': ['PACK ANJAJAVY', 'PACK MIAVANA', 'PACK ISLAND RETREAT'],
            'section-iii': ['PACK AVENTURE GRAND SUD', 'PACK DESERT DREAM'],
            'section-iv': ['PACK EVENEMENT / HONEYMOON', 'PACK MOONLIGHT ESCAPE'],
        },
    },
    en: {
        heroEyebrow: 'Contact and booking',
        heroTitle: 'Plan your stay in Madagascar',
        heroText: 'Contact us to organize your next exceptional journey. Our team will reply within 24 hours.',
        formTitle: 'Booking request',
        labels: {
            fullName: 'Full name *',
            email: 'Email *',
            phone: 'Phone *',
            section: 'Section',
            pack: 'Pack',
            numberOfPeople: 'Number of guests',
            arrivalDate: 'Preferred arrival date',
            message: 'Message *',
            terms: 'I accept the booking and collaboration terms *',
        },
        placeholders: {
            fullName: 'Your name',
            email: 'your@email.com',
            phone: '+261 XX XXX XXXX',
            section: '-- Select a section --',
            pack: '-- Select a pack --',
            numberOfPeople: '2',
            message: 'Details of your request, special expectations, etc.',
        },
        submit: 'Send my request',
        alerts: {
            required: 'Please fill in all required fields.',
            terms: 'You must accept the general terms.',
            success: 'Your request has been sent successfully. We will contact you within 24 hours.',
            error: 'An error occurred. Please try again.',
        },
        infoTitle: 'Information',
        email: 'Email',
        phone: 'Phone',
        location: 'Location',
        responseTitle: 'Response time',
        responseText: 'We will contact you within 24 hours to discuss your request.',
        depositTitle: 'Required deposit',
        depositText: 'A 50% deposit is required to confirm your booking.',
        termsTitle: 'Booking and collaboration terms',
        conditionCards: [
            ['Booking confirmation', 'A booking is confirmed upon written acceptance of the quote and receipt of the 50% deposit. The remaining balance is due 30 days before arrival.'],
            ['Payment', 'A 50% deposit secures reservations. The remaining balance is paid 30 days before arrival.'],
            ['Cancellation policy', 'More than 30 days: deposit retained. 15 to 30 days: possible fees. Less than 15 days: up to 100% charged.'],
            ['Amendments', 'Confirmed bookings may be amended subject to availability and supplier fees.'],
            ['Rates', 'All rates are confidential and reserved exclusively for our tourism partners.'],
            ['Force majeure', 'Neither party is responsible for circumstances beyond its control.'],
        ],
        commitmentTitle: 'Our commitment',
        commitmentText: 'As a 100% Malagasy Destination Management Company, we are committed to transparency, flexibility, exceptional service and responsible tourism.',
        sections: [
            { id: 'section-i', label: 'SECTION I - Creative and thematic special packs' },
            { id: 'section-ii', label: 'SECTION II - THE FASCINATING WORLD SERIE' },
            { id: 'section-iii', label: 'SECTION III - ANDEMIA SIGNATURE DESTINATIONS' },
            { id: 'section-iv', label: 'SECTION IV - GREAT SOUTH CIRCUIT' },
        ],
        packs: {
            'section-i': ['PHOTOGRAPHER PACK', 'SAFARI SILENCE PACK'],
            'section-ii': ['ANJAJAVY PACK', 'MIAVANA PACK', 'ISLAND RETREAT PACK'],
            'section-iii': ['GREAT SOUTH ADVENTURE PACK', 'DESERT DREAM PACK'],
            'section-iv': ['EVENT / HONEYMOON PACK', 'MOONLIGHT ESCAPE PACK'],
        },
    },
});

const availablePacks = computed(() =>
    (copy.value.packs[formData.value.section] || []).map((label) => ({
        id: label.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''),
        label,
    }))
);

const handleSectionChange = () => {
    formData.value.pack = '';
};

const resetForm = () => {
    formData.value = {
        fullName: '',
        email: '',
        phone: '',
        section: '',
        pack: '',
        numberOfPeople: '',
        arrivalDate: '',
        message: '',
        agreeToTerms: false,
    };
};

const submitForm = async () => {
    if (!formData.value.fullName || !formData.value.email || !formData.value.phone || !formData.value.message) {
        showNotification(copy.value.alerts.required, 'error');
        return;
    }

    if (!formData.value.agreeToTerms) {
        showNotification(copy.value.alerts.terms, 'error');
        return;
    }

    try {
        const response = await fetch('/api/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: JSON.stringify(formData.value),
        });

        if (response.ok) {
            showNotification(copy.value.alerts.success, 'success');
            resetForm();
        } else {
            showNotification(copy.value.alerts.error, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(copy.value.alerts.error, 'error');
    }
};
</script>

<template>
    <GuestLayout>
        <div v-if="notification" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" aria-live="polite" @click.self="notification = null">
            <div class="w-full max-w-xl rounded-3xl border px-6 py-5 text-sm font-medium shadow-2xl transition duration-300" :class="notificationType === 'success' ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-rose-300 bg-rose-50 text-rose-800'">
                {{ notification }}
            </div>
        </div>
        <section class="relative overflow-hidden bg-brand-gradient py-24 text-brand-ice">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgb(56_148_178/0.28),transparent_34%)]" />
            <div class="relative mx-auto grid max-w-6xl gap-10 px-6 lg:grid-cols-[1fr_0.72fr] lg:items-end">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-orange-500">{{ copy.heroEyebrow }}</p>
                    <h1 class="mt-4 max-w-3xl text-4xl font-semibold sm:text-6xl">{{ copy.heroTitle }}</h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-brand-ice/85">{{ copy.heroText }}</p>
                </div>
                <div class="dynamic-surface rounded-lg border border-brand-ice/15 bg-brand-ice/10 p-6 backdrop-blur-md">
                    <div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
                        <div>
                            <p class="text-3xl font-semibold text-brand-ice">24h</p>
                            <p class="mt-1 text-sm text-brand-ice/70">{{ copy.responseTitle }}</p>
                        </div>
                        <div>
                            <p class="text-3xl font-semibold text-brand-ice">50%</p>
                            <p class="mt-1 text-sm text-brand-ice/70">{{ copy.depositTitle }}</p>
                        </div>
                        <div>
                            <p class="text-3xl font-semibold text-brand-ice">100%</p>
                            <p class="mt-1 text-sm text-brand-ice/70">Madagascar DMC</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-6xl px-6 py-16">
            <div class="grid gap-12 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <div class="dynamic-surface overflow-hidden rounded-lg border border-brand-blue/20 bg-white shadow-[0_24px_70px_rgb(7_19_23/0.08)]">
                        <div class="border-b border-brand-blue/10 bg-gradient-to-r from-brand-ice via-white to-brand-blue/10 px-6 py-7 sm:px-8">
                            <p class="text-xs font-semibold uppercase tracking-[0.32em] text-brand-blue">Booking form</p>
                            <h2 class="mt-3 text-2xl font-semibold text-brand-night sm:text-3xl">{{ copy.formTitle }}</h2>
                        </div>

                        <form @submit.prevent="submitForm" class="grid gap-6 p-6 sm:p-8 md:grid-cols-2">
                            <div v-if="notification" class="md:col-span-2">
                                <div :class="[
                                    'rounded-3xl border px-4 py-4 text-sm font-medium shadow-md',
                                    notificationType === 'success'
                                        ? 'border-emerald-300 bg-emerald-50 text-emerald-800'
                                        : 'border-rose-300 bg-rose-50 text-rose-800',
                                ]"
                                >
                                    {{ notification }}
                                </div>
                            </div>
                            <div>
                                <label for="fullName" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.fullName }}</label>
                                <input v-model="formData.fullName" type="text" id="fullName" :placeholder="copy.placeholders.fullName" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night placeholder-brand-night/35 focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10" required />
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.email }}</label>
                                <input v-model="formData.email" type="email" id="email" :placeholder="copy.placeholders.email" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night placeholder-brand-night/35 focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10" required />
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.phone }}</label>
                                <input v-model="formData.phone" type="tel" id="phone" :placeholder="copy.placeholders.phone" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night placeholder-brand-night/35 focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10" required />
                            </div>

                            <div>
                                <label for="section" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.section }}</label>
                                <select v-model="formData.section" @change="handleSectionChange" id="section" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10">
                                    <option value="">{{ copy.placeholders.section }}</option>
                                    <option v-for="section in copy.sections" :key="section.id" :value="section.id">
                                        {{ section.label }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label for="pack" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.pack }}</label>
                                <select v-model="formData.pack" id="pack" :disabled="!formData.section" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10 disabled:bg-brand-ice disabled:text-brand-night/40">
                                    <option value="">{{ copy.placeholders.pack }}</option>
                                    <option v-for="pack in availablePacks" :key="pack.id" :value="pack.id">
                                        {{ pack.label }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label for="numberOfPeople" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.numberOfPeople }}</label>
                                <input v-model.number="formData.numberOfPeople" type="number" id="numberOfPeople" :placeholder="copy.placeholders.numberOfPeople" min="1" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night placeholder-brand-night/35 focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10" />
                            </div>

                            <div>
                                <label for="arrivalDate" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.arrivalDate }}</label>
                                <input v-model="formData.arrivalDate" type="date" id="arrivalDate" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10" />
                            </div>

                            <div class="md:col-span-2">
                                <label for="message" class="block text-sm font-medium text-brand-night/75">{{ copy.labels.message }}</label>
                                <textarea v-model="formData.message" id="message" rows="5" :placeholder="copy.placeholders.message" class="mt-2 w-full rounded-lg border border-brand-blue/20 bg-brand-ice/40 px-4 py-3 text-brand-night placeholder-brand-night/35 focus:border-brand-blue focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-blue/10" required></textarea>
                            </div>

                            <div class="flex items-start gap-3 rounded-lg border border-brand-blue/15 bg-brand-ice/50 p-4 md:col-span-2">
                                <input v-model="formData.agreeToTerms" type="checkbox" id="agreeToTerms" class="mt-1 rounded border-brand-blue/30 text-brand-blue focus:ring-4 focus:ring-brand-blue/20" required />
                                <label for="agreeToTerms" class="text-sm leading-6 text-brand-night/70">{{ copy.labels.terms }}</label>
                            </div>

                            <button type="submit" class="md:col-span-2 w-full rounded-lg bg-brand-night px-6 py-4 font-semibold text-brand-ice shadow-lg shadow-brand-night/15 transition hover:bg-brand-blue">
                                {{ copy.submit }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="space-y-6 lg:sticky lg:top-24 lg:self-start">
                    <div class="dynamic-surface rounded-lg border border-brand-blue/20 bg-white p-6 shadow-[0_18px_45px_rgb(7_19_23/0.07)]">
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-brand-blue">Direct contact</p>
                        <h3 class="mt-3 mb-5 text-xl font-semibold text-brand-night">{{ copy.infoTitle }}</h3>
                        <div class="space-y-4">
                            <div class="rounded-lg bg-brand-ice p-4">
                                <p class="text-xs uppercase tracking-[0.2em] text-brand-night/45">{{ copy.email }}</p>
                                <p class="mt-1 font-semibold text-brand-night">contact@andemiabespoketravel.mg</p>
                            </div>
                            <div class="rounded-lg bg-brand-ice p-4">
                                <p class="text-xs uppercase tracking-[0.2em] text-brand-night/45">{{ copy.phone }}</p>
                                <p class="mt-1 font-semibold text-brand-night">+261325764508</p>
                            </div>
                            <div class="rounded-lg bg-brand-ice p-4">
                                <p class="text-xs uppercase tracking-[0.2em] text-brand-night/45">{{ copy.location }}</p>
                                <p class="mt-1 font-semibold text-brand-night">Antananarivo, Madagascar</p>
                            </div>
                        </div>
                    </div>

                    <div class="dynamic-surface rounded-lg border border-brand-blue/20 bg-brand-blue/10 p-6">
                        <div class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-blue text-sm font-bold text-brand-ice">01</span>
                            <div>
                                <h3 class="font-semibold text-brand-night">{{ copy.responseTitle }}</h3>
                                <p class="mt-2 text-sm leading-6 text-brand-night/70">{{ copy.responseText }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="dynamic-surface rounded-lg border border-brand-blue/20 bg-brand-night p-6 text-brand-ice">
                        <div class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-blue text-sm font-bold">02</span>
                            <div>
                                <h3 class="font-semibold">{{ copy.depositTitle }}</h3>
                                <p class="mt-2 text-sm leading-6 text-brand-ice/75">{{ copy.depositText }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="bg-brand-ice py-16">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-10">
                    <p class="text-sm uppercase tracking-[0.3em] text-brand-blue">Terms</p>
                    <h2 class="mt-2 text-3xl font-semibold text-brand-night">{{ copy.termsTitle }}</h2>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="(card, index) in copy.conditionCards" :key="card[0]" class="dynamic-surface rounded-lg border border-brand-blue/15 bg-white p-6 shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-[0.24em] text-brand-blue">{{ String(index + 1).padStart(2, '0') }}</span>
                        <h3 class="mt-4 text-lg font-semibold text-brand-night">{{ card[0] }}</h3>
                        <p class="mt-3 text-sm leading-6 text-brand-night/70">{{ card[1] }}</p>
                    </div>
                </div>

                <div class="dynamic-surface mt-8 rounded-lg border border-brand-blue/25 bg-gradient-to-r from-brand-night to-brand-blue p-8 text-brand-ice shadow-xl shadow-brand-night/10">
                    <h3 class="text-xl font-semibold">{{ copy.commitmentTitle }}</h3>
                    <p class="mt-3 max-w-4xl leading-7 text-brand-ice/82">{{ copy.commitmentText }}</p>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>

<style scoped>
input:focus,
textarea:focus,
select:focus {
    outline: none;
}
</style>
