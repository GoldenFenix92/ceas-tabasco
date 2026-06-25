import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.ts', 'resources/js/theme.ts', 'resources/js/language.ts'],
            refresh: true,
        }),
    ],
});
