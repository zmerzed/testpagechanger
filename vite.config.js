import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'

import fs from 'fs-extra'
import { resolve } from 'path'

export default defineConfig({
    build: {
        outDir: 'build',      // 👈 root/build
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue(),
        // 👇 Copy build output + manifest to public
        {
            name: 'copy-build-to-public',
            closeBundle: async () => {
                const rootBuild = resolve('build')
                const publicBuild = resolve('public/build')

                // clean destination
                await fs.remove(publicBuild)

                // copy all assets
                await fs.copy(rootBuild, publicBuild)

                // explicitly ensure manifest is where Laravel expects it
                await fs.ensureDir(publicBuild)
                await fs.copy(
                    resolve('build/.vite/manifest.json'),
                    resolve('public/build/manifest.json')
                )

                console.log('✔ build and manifest copied to public/build')
            }
        }
    ],
})