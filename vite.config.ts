import { execSync } from 'node:child_process';
import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig, lazyPlugins } from 'vite-plus';

/**
 * Plugin Wayfinder memanggil `php artisan wayfinder:generate`, sedangkan
 * image build Cloudflare Pages hanya berisi Node (tanpa PHP). Karena itu
 * plugin dilewati saat PHP tidak tersedia; berkas hasil generate
 * (resources/js/{actions,routes,wayfinder}) ikut di-commit ke repositori.
 *
 * Set SKIP_WAYFINDER=1 untuk memaksa melewati, atau WAYFINDER_FORCE=1 untuk
 * memaksa menjalankan walau deteksi gagal.
 */
const phpAvailable = ((): boolean => {
    if (process.env.SKIP_WAYFINDER === '1') {
        return false;
    }

    if (process.env.WAYFINDER_FORCE === '1') {
        return true;
    }

    try {
        execSync('php -v', { stdio: 'ignore' });

        return true;
    } catch {
        return false;
    }
})();

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts'],
            refresh: true,
        }),
        inertia(),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        ...(phpAvailable
            ? [
                  wayfinder({
                      formVariants: true,
                  }),
              ]
            : []),
    ]),
    server: {
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    lint: {
        ignorePatterns: [
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'tailwind.config.js',
            'resources/js/actions/**',
            'resources/js/components/ui/*',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
        ],
        options: {
            denyWarnings: true,
            typeAware: true,
        },
    },
    fmt: {
        printWidth: 80,
        tabWidth: 4,
        singleQuote: true,
        semi: true,
        singleAttributePerLine: false,
        htmlWhitespaceSensitivity: 'css',
        ignorePatterns: [
            '.github/**',
            'docs/**',
            'composer.json',
            'resources/js/components/ui/*',
            'resources/views/mail/*',
        ],
        sortTailwindcss: {
            functions: ['clsx', 'cn', 'cva'],
            stylesheet: 'resources/css/app.css',
        },
    },
});
