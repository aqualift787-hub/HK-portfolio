import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import path from 'path'

export default defineConfig(({ mode }) => ({
  base: mode === 'production' ? '/portfolio/client/' : '/',
  plugins: [react()],
  resolve: {
    alias: { '@': path.resolve(__dirname, './src') }
  },
  server: {
    port: 5173,
    host: '0.0.0.0',
    proxy: {
      '/api': {
        target: 'http://localhost/portfolio/backend',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/api/, '')
      },
      '/portfolio/backend': {
        target: 'http://localhost',
        changeOrigin: true
      }
    }
  }
}))
