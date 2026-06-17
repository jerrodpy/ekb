import tailwindcss from '@tailwindcss/vite'

export default defineNuxtConfig({
  compatibilityDate: '2025-06-17',

  future: {
    compatibilityVersion: 4,
  },

  modules: ['@nuxt/eslint'],

  routeRules: {
    '/': { redirect: '/invoices' },
  },

  css: ['~/assets/css/main.css'],

  runtimeConfig: {
    apiBaseServer: 'http://nginx:8080/api',
    public: {
      apiBase: 'http://localhost:8077/api',
    },
  },

  devServer: {
    host: '0.0.0.0',
    port: 3000,
  },

  vite: {
    plugins: [tailwindcss()],
    server: {
      hmr: {
        port: 24678,
        clientPort: 24678,
      },
      watch: {
        usePolling: true,
      },
    },
  },
})
