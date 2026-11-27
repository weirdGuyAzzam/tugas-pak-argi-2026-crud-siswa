import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],

    css: {
        preprocessorOptions: {
            scss: {
                // sembunyikan warning yang berasal dari node_modules (Bootstrap)
                quietDeps: true,
                // sembunyikan jenis warning spesifik (termasuk dari app.scss kita sendiri)
                silenceDeprecations: [
                    'import',
                    'mixed-decls',
                    'color-functions',
                    'global-builtin',
                    'if-function',
                ],
            },
        },
    }
});
