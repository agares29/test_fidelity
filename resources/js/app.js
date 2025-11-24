import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'

// Vuetify
import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import '@mdi/font/css/materialdesignicons.css'

import { es } from 'vuetify/locale'

const vuetify = createVuetify({
    locale: {
        locale: 'es',
        messages: { es },
    },
    icons: {
        defaultSet: 'mdi',
    },
    components,
    directives,
})

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue')
        return pages[`./Pages/${name}.vue`]()
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(vuetify)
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
