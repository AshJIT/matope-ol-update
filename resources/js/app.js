import './bootstrap';

// Import modules...
import { createApp, h } from 'vue';
import { createInertiaApp, Head, Link } from '@inertiajs/vue3';
import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';

createInertiaApp({
    title: (title) => title ? `Matope Kindex - ${title}` : 'Matope Kindex',
    resolve: (name) => import.meta.glob('./Pages/**/*.vue')[`./Pages/${name}.vue`](),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .mixin({ methods: { route } })
            .use(plugin)
            .use(PrimeVue, { theme: { preset: Aura, options: { darkModeSelector: '.dark' } } })
            .component('Link', Link)
            .component('Head', Head)
            .mount(el);
    },
    progress: { color: '#4B5563' },
});
