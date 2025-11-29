import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'
import { createI18n } from 'vue-i18n';
import messages from './lang/es.json';

import '../scss/app.scss';

// Components
import Layout from './Layout/Layout.vue'

const i18n = createI18n({
    legacy: false,
    locale: 'es',
    messages: { es: messages },
});

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue')
        return pages[`./Pages/${name}.vue`]()
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(i18n)
            .component('Layout', Layout)
            .mixin({
                methods: {
                    navigate(url, options = {}) {
                        router.visit(url, options)
                    },
                },
            })
            .mixin({ methods: { route } })
            .mount(el)
    },
})
