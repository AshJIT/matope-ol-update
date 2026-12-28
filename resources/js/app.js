import './bootstrap';

// Import modules...
import { createApp, h } from 'vue';
import { createInertiaApp, Head, Link } from '@inertiajs/vue3';
import PrimeVue from 'primevue/config';
import { definePreset } from '@primeuix/themes';
import Aura from '@primeuix/themes/aura';

const swampColor = (name) => `var(--color-swamp-${name})`;
const matopeColor = (name) => `var(--color-matope-${name})`;

const MatopePreset = definePreset(Aura, {
    semantic: {
        colorScheme: {
            light: {
                surface: {
                    100: matopeColor('lighttan'),
                    200: matopeColor('lightbrownalt'),
                    300: matopeColor('lightbrownalt'),
                    400: matopeColor('brown'),
                    500: matopeColor('brown'),
                    600: matopeColor('darkbrown'),
                    700: matopeColor('darkbrown'),
                    800: matopeColor('darkbrown'),
                },
                primary: {
                    color: matopeColor('darktan'),
                    hoverColor: matopeColor('darkertan'),
                    activeColor: matopeColor('darkertan'),
                },
                highlight: {
                    background: matopeColor('green'),
                    focusBackground: matopeColor('lightgreen'),
                    color: '#ffffff',
                    focusColor: '#ffffff',
                },
            },
            dark: {
                surface: {
                    0: swampColor('text'),
                    300: swampColor('text-soft'),
                    400: swampColor('muted'),
                    500: swampColor('line-hover'),
                    600: swampColor('line'),
                    700: swampColor('line'),
                    800: swampColor('chip-hover'),
                    900: swampColor('chip'),
                    950: swampColor('field'),
                },
                primary: {
                    color: swampColor('link'),
                    hoverColor: swampColor('link-hover'),
                    activeColor: swampColor('link-hover'),
                },
                highlight: {
                    background: swampColor('btn'),
                    focusBackground: swampColor('btn-hover'),
                    color: swampColor('text'),
                    focusColor: swampColor('text'),
                },
            },
        },
    },
});

createInertiaApp({
    title: (title) => title ? `Matope Kindex - ${title}` : 'Matope Kindex',
    resolve: (name) => import.meta.glob('./Pages/**/*.vue')[`./Pages/${name}.vue`](),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .mixin({ methods: { route } })
            .use(plugin)
            .use(PrimeVue, { theme: { preset: MatopePreset, options: { darkModeSelector: '.dark' } } })
            .component('Link', Link)
            .component('Head', Head)
            .mount(el);
    },
    progress: { color: '#4B5563' },
});
