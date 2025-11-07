import './bootstrap';

import { createApp, h } from 'vue'
import axios from 'axios'
import { createInertiaApp, Link } from '@inertiajs/vue3'

axios.defaults.baseURL = 'http://127.0.0.1:8000'
createInertiaApp({
    resolve: async name => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
        return pages[`./Pages/${name}.vue`]
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .component('Link', Link)
            .mount(el)
    },
})