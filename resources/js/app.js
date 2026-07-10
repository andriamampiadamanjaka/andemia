import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
const revealSelector = [
    'main section',
    'main article',
    'main form',
    'main .bg-white',
    'main .bg-slate-50',
    'main .bg-slate-100',
].join(',');

const initMotion = () => {
    if (typeof window === 'undefined' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const revealElements = () => {
        document.querySelectorAll(revealSelector).forEach((element, index) => {
            if (element.classList.contains('motion-ready')) {
                return;
            }

            element.classList.add('motion-ready');
            element.style.setProperty('--motion-delay', `${Math.min(index % 8, 6) * 55}ms`);
            observer.observe(element);
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('motion-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px',
        },
    );

    const mutationObserver = new MutationObserver(() => revealElements());

    revealElements();
    mutationObserver.observe(document.body, {
        childList: true,
        subtree: true,
    });
};

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);

        initMotion();

        return app;
    },
    progress: {
        color: '#4B5563',
    },
});
