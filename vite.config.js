import laravel from "laravel-vite-plugin";
import {resolve} from 'path';
import {viteStaticCopy} from 'vite-plugin-static-copy'
import vue2 from '@vitejs/plugin-vue2'
import {defineConfig} from "vite";
import path from 'path';

function my_hash() {
    return Date.now();
}

export default defineConfig({
    resolve: {
        extensions: ['.vue', '*', '.js', '.css'],
        alias: {
            vue: 'vue/dist/vue.esm.js',
            '@': __dirname + '/resources',
            '~': __dirname + '/node_modules',
            '$': 'jQuery',
            tinymce: path.resolve(__dirname, 'node_modules/tinymce')
        },
    },
    plugins: [
        vue2(),
        viteStaticCopy({
            targets: [
                {src: 'fonts', dest: ''},
                {src: 'images', dest: ''},
                {src: 'css/sitemap.xsl', dest: 'css'},
                {src: path.resolve(__dirname, 'node_modules/tinymce/skins'), dest: 'tinymce'}
            ]
        }),
        laravel({
            input: [
                'resources/js/admin.js',
                'resources/js/app.js',
                'resources/js/w-app.js',
                'resources/js/spa.js',
                'resources/js/seller.js',
                'resources/js/sellers.js',
                'resources/js/swagger-app.js',
                'resources/js/swagger-remote-panel.js'
            ],
            buildDirectory: '.',
            refresh: true,
        }),
    ],
    /*define: {
        global: {},
    },*/
    root: 'resources',
    base: "",
    build: {
        terserOptions: {
            compress: {
                drop_console: true,
                dead_code: false,
                global_defs: {
                    DEBUG: false
                }
            },
        },
        cssCodeSplit: true,
        chunkSizeWarningLimit: 5000,
        outDir: resolve(__dirname, 'public/dist'),
        emptyOutDir: true,
        manifest: true,
        // ssrManifest: true,
        minify: 'terser',
        rollupOptions: {
            input: [
                'resources/js/admin.js',
                'resources/js/swagger-app.js',
                'resources/js/swagger-remote-panel.js',
                'resources/js/app.js',
                'resources/js/w-app.js',
                'resources/js/spa.js',
                'resources/js/seller.js',
                'resources/js/sellers.js',
                'resources/css/error-page.css',
                'resources/sass/front.scss',
                'resources/sass/site.scss',
                'resources/sass/back.scss',
                'resources/sass/admin.scss',
                'resources/css/main.css',
                'resources/css/back.css',
                'resources/css/main-fonts.css',
                'resources/css/app.css'
            ],
            output: {
                assetFileNames: 'build/[ext]/[name].' + my_hash() + '[extname]',
                chunkFileNames: 'build/chunks/[name].' + my_hash() + '.js',
                entryFileNames: 'build/js/[name].' + my_hash() + '.js'
            },
        },
    },
    server: {
        cors: true,
        hmr: {
            host: 'localhost',
        },
        strictPort: true,
        port: 3000,

    },
    optimizeDeps: {
        include: [
            'vue',
            'axios'
        ],
        exclude: [
            'component-composable'
        ]
    }
}) 


