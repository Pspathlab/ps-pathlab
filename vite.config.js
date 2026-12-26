import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/frontend.js',
                'resources/js/bootstrap.js',

                // Filament Admin Theme
                'resources/css/filament/admin/theme.css',

                'resources/css/login.css',
                'resources/css/frontend.css',
                'resources/css/registration.css',
                'resources/css/verifyotp.css',
            ],
            refresh: true,
        }),
    ],
})
