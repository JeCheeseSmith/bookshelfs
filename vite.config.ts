//
//   - SPDX-FileCopyrightText: 2026 Kars van Velzen
//   - SPDX-License-Identifier: AGPL-3.0-or-later
//
import { createAppConfig } from '@nextcloud/vite-config'
import { defineConfig, type ViteDevServer, type Connect } from 'vite'
import stylelint from "vite-plugin-stylelint";


const rewriteMiddlewarePlugin = {
    name: 'rewriteAssetsUrl',
    configureServer(server: ViteDevServer) {
        server.middlewares.use((req: any, res, next: Connect.NextFunction): void => {
            const m = req.url?.match(/\/js\/bookshelfs-(.*)\.mjs$/)
            if (m) {
                if (m[1] === 'bookshelfs') {
                    req.url = req.url?.replace(/\/js\/bookshelfs-.*.mjs/, '/src/main.ts')
                } else {
                    req.url = req.url?.replace(
                        /\/js\/bookshelfs-.*.mjs/,
                        `/src/${m[1]}.js`,
                    )
                }
            }
            next()
        })
    },
}

const config =
    createAppConfig({
      main: 'src/main.ts',
    }, {
        config: {
            server: {
                allowedHosts: [
                    'host.docker.internal',
                    'localhost',
                    'nextcloud.local',
                ],
            },
            build: {
                sourcemap: false,
                cssCodeSplit: true,
            rollupOptions: {
                    output: {
                        manualChunks(id: string) {
                            if (id.includes('node_modules')) {  // split on libraries
                                if (id.includes('/node_modules/vue')) return 'vendor-vue'
                                if (id.includes('/node_modules/vuedraggable') || id.includes('/node_modules/sortablejs')) return 'vendor-draggable'
                                if (id.includes('/node_modules/@nextcloud')) return 'vendor-nextcloud'
                                return 'vendor'
                            }
                        }
                    }
                }
            },
            css: {
                modules: {
                    localsConvention: "camelCase",
                },
            },
            plugins: [stylelint(), rewriteMiddlewarePlugin],
        },
        inlineCSS: {relativeCSSInjection: true},
    })

export default config
