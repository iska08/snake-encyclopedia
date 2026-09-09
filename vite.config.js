import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import glob from 'fast-glob';

export default defineConfig({
    plugins: [
        laravel({
            input: glob.sync([
                'resources/css/*.css',
                'resources/css/components/*.css',
                'resources/css/taxonomy/*.css',
                'resources/js/*.js',
            ]),
            refresh: true,
        }),
        tailwindcss(),
    ],
});