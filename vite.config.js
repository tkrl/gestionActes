import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/auth.css',
                'resources/css/admin-dashboard.css',
                'resources/css/auth-admin.css',
                'resources/css/centre-sante-register.css',
                'resources/css/centre-sante-login.css',
                'resources/css/auth-citoyen.css',
                'resources/css/citoyen/citoyen.css',
                'resources/js/app.js',
                'resources/js/cameroun-data.js',
                'resources/js/auth.js',
                'resources/js/auth-citoyen.js',
                'resources/js/auth-admin.js',
                'resources/js/centre-sante-register.js',
                'resources/js/centre-management-utilities.js',
                'resources/js/cameroun-data.js',
                'resources/js/admin-dashboard.js',
                'resources/js/citoyen/citoyen.js',
                'resources/js/centre-sante-login.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});

