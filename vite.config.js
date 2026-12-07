import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Bulma stack — public phishing/training pages (x-layout).
                'resources/sass/app.sass',
                // Tailwind stack — Breeze auth pages and admin UI (layouts/app, layouts/guest).
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        })
    ],
});
