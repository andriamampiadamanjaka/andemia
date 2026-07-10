import { mount } from '@vue/test-utils';
import { describe, it, expect, vi } from 'vitest';

// Mock @inertiajs/vue3 to avoid runtime side-effects from Head or router during tests
vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div />' },
    router: { patch: () => {}, delete: () => {} },
}));

import Prospections from './Index.vue';

describe('Prospections Index', () => {
    it('affiche les prospections et ouvre le modal Transformer en client', async () => {
        const prospections = [
            { id: 1, full_name: 'Alice', email: 'a@example.com', phone: '012', section: 'S1', pack: 'P1', number_of_people: 2, created_at: '2026-07-10T12:34:56' , has_been_contacted: false},
            { id: 2, full_name: 'Bob', email: 'b@example.com', phone: '034', section: 'S2', pack: 'P2', number_of_people: 4, created_at: '2026-07-09T08:00:00' , has_been_contacted: true},
        ];

        const wrapper = mount(Prospections, {
            props: { prospections },
            global: {
                stubs: {
                    AuthenticatedLayout: {
                        template: '<div><slot name="header"/><slot/></div>',
                    },
                    Head: true,
                    Modal: {
                        props: ['show'],
                        template: '<div v-if="$props.show"><slot/></div>',
                    },
                },
            },
        });

        // Vérifie que les noms complets apparaissent
        expect(wrapper.html()).toContain('Alice');
        expect(wrapper.html()).toContain('Bob');

        // Trouve le bouton "Transformer en client" pour Bob (contacté)
        const buttons = wrapper.findAll('button');
        const transformButtons = buttons.filter((b) => b.text().includes('Transformer en client'));
        expect(transformButtons.length).toBeGreaterThan(0);

        // Cliquer sur le premier bouton "Transformer en client"
        await transformButtons[0].trigger('click');

        // Le contenu du modal (texte d'alerte) doit maintenant être visible
        expect(wrapper.html()).toContain("Cette fonctionnalité n'est pas disponible.");
    });
});
