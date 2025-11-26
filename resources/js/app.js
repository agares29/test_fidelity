import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'

import '../scss/app.scss';

// Components
import Layout from './Layout/Layout.vue'

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue')
        return pages[`./Pages/${name}.vue`]()
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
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
