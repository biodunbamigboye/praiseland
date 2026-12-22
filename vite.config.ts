import { fileURLToPath, URL } from 'node:url'

import laravel from 'laravel-vite-plugin'
import { defineConfig, type Plugin } from 'vite'
import vue from '@vitejs/plugin-vue'

// Shared chunks must not accidentally pull the SPA framework into public pages.
const publicBundleBoundary: Plugin = {
  name: 'public-bundle-boundary',
  apply: 'build',
  generateBundle(_options, bundle) {
    const entry = Object.values(bundle).find(
      output =>
        output.type === 'chunk' &&
        output.facadeModuleId?.replace(/\\/g, '/').endsWith('/resources/js/public/main.ts')
    )
    if (!entry || entry.type !== 'chunk') {
      this.error('Missing public website entrypoint')
    }
    const pending = [entry.fileName]
    const visited = new Set<string>()
    while (pending.length) {
      const file = pending.pop()!
      if (visited.has(file)) continue
      visited.add(file)
      const chunk = bundle[file]
      if (chunk?.type !== 'chunk') continue
      for (const module of Object.keys(chunk.modules)) {
        const normalizedModule = module.replace(/\\/g, '/')
        if (/node_modules\/(?:@vue\/|vue\/|vue-router\/|pinia\/|reka-ui\/|lucide-vue-next\/)/.test(normalizedModule)) {
          this.error(`Public website imports SPA dependency: ${module}`)
        }
      }
      pending.push(...chunk.imports, ...chunk.dynamicImports)
    }
  },
}

export default defineConfig({
  plugins: [
    publicBundleBoundary,
    laravel({
      input: ['resources/js/main.ts', 'resources/js/public/main.ts'],
      refresh: true,
    }),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false,
        },
      },
    }),
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
    },
  },
})
