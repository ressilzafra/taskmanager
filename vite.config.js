import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import vuetify from 'vite-plugin-vuetify'
import tailwind from '@tailwindcss/vite'

export default defineConfig({
  plugins: [
    tailwind(),
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true,
    }),
    vue(),
    vuetify({ autoImport: true }), // <-- add this
  ],
})
