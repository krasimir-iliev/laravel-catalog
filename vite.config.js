import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    base: './',
    plugins: [
        laravel({
            input: [
                // Core
                'resources/sass/app.scss',
                'resources/js/app.js',

                // DataTables
                'resources/sass/modules/datatables.scss',
                'resources/js/modules/datatables.js',

                // Fancybox
                'resources/sass/modules/fancybox.scss',
                'resources/js/modules/fancybox.js',

                // Forms
                'resources/sass/modules/forms.scss',
                'resources/js/modules/forms.js',

                // Highcharts
                'resources/sass/modules/highcharts.scss',
                'resources/js/modules/highcharts.js',

                // NVD3
                'resources/sass/modules/nvd3.scss',
                'resources/js/modules/nvd3.js',

                // Sortable
                'resources/sass/modules/sortable.scss',
                'resources/js/modules/sortable.js',
            ],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                silenceDeprecations: [
                    'import',
                    'color-functions',
                    'global-builtin',
                    'if-function',
                    'abs-percent',
                ],
            },
        },
    },
    build: {
        chunkSizeWarningLimit: 500,
        rolldownOptions: {
            checks: {
                pluginTimings: false,
            },
        },
    },
});
