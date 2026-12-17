import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/site.css', 'resources/css/rfq.css', 'resources/js/app.js', 'resources/js/demo.js', 'resources/css/admin.css', 'resources/js/admin.js', 'resources/css/crm.css', 'resources/js/crm.js', 'resources/css/hero-die.css', 'resources/js/lab/hero.js', 'resources/css/lab.css', 'resources/js/lab/lab.js', 'resources/css/lab-dev.css'],
            refresh: false,
        }),
    ],
    build: {
        target: 'es2020',
    },
});
