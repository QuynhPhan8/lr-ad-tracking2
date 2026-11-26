import './bootstrap';

import { createApp, h } from 'vue';
import { createInertiaApp, Link, Head } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

import GCard from './Components/GCard.vue';
import GForm from './Components/GForms/GForm.vue';
import GField from './Components/GForms/GField.vue';

import VTooltip from './directives/v-tooltip';

const appTitle = document.querySelector('title').innerText;

createInertiaApp({
    title: (title) => `${title} - ${appTitle}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const myApp = createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .component('Link', Link)
            .component('Head', Head)
            .component('GCard', GCard)
            .component('GForm', GForm)
            .component('GField', GField);

        myApp.config.globalProperties.lang = window.lang;
        myApp.config.globalProperties.__ = window.__;
        myApp.config.globalProperties.__l = window.__l;
        myApp.config.globalProperties.__u = window.__u;
        myApp.config.globalProperties.trans_choice = window.trans_choice;

        myApp.config.globalProperties.numberHelper = window.numberHelper;
        myApp.config.globalProperties.dateHelper = window.dateHelper;
        myApp.config.globalProperties.public_path = window.public_path;
        myApp.config.globalProperties.asset_path = window.asset_path;
        myApp.config.globalProperties.storage_path = window.storage_path;


        myApp.directive("number-format", {
            mounted(el, binding, vnode, prevVnode) {
                el.innerText = numberHelper.formatNumber(binding.value);
            },
            updated(el, binding, vnode, prevVnode) {
                el.innerText = numberHelper.formatNumber(binding.value);
            },
        });

        myApp.directive('tooltip', VTooltip);

        return myApp.mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
