import react from '@vitejs/plugin-react'
import { defineConfig } from 'vite'

// https://vite.dev/config/
export default defineConfig({
  plugins: [react()],
  server: {
    // Forward API calls to the Symfony server, so no CORS setup is needed in development.
    // Docker sets API_PROXY_TARGET (compose.yaml); `npm run dev` uses `symfony serve`.
    proxy: {
      '/api': process.env.API_PROXY_TARGET ?? 'http://127.0.0.1:8000',
    },
    // Only in Docker on Windows: file changes on the Windows disk do not reach
    // the container as events, so Vite has to look for them.
    watch: { usePolling: process.env.VITE_USE_POLLING === 'true' },
  },
})
