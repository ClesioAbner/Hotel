import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                // Headings — exposed as var(--font-serif)
                bunny('Cormorant Garamond', {
                    alias: 'serif',
                    variable: '--font-serif',
                    weights: [400, 500],
                    fallbacks: ['Georgia', 'serif'],
                }),
                // Body text — exposed as var(--font-sans)
                bunny('Jost', {
                    alias: 'sans',
                    variable: '--font-sans',
                    weights: [300, 400, 500, 600],
                    fallbacks: ['system-ui', 'sans-serif'],
                }),
            ],
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
