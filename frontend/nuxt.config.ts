export default defineNuxtConfig({
  devtools: { enabled: true },
  modules: [
    '@nuxtjs/tailwindcss',
    '@nuxt/icon',
    '@pinia/nuxt'
  ],
    plugins: ['~/plugins/gsap.js'],
  css: ['~/assets/css/main.css'],
  tailwindcss: {
    configPath: './tailwind.config.js'
  },
  build: {
    transpile: ['gsap'],
  },
  app: {
    head: {
      title: 'Wisata Bahari Indonesia - Jelajahi Surga Bahari Nusantara',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        {
          name: 'description',
          content: 'Temukan pantai-pantai eksotis, terumbu karang menakjubkan, dan pulau-pulau tersembunyi di seluruh kepulauan Indonesia. Portal wisata bahari terlengkap Nusantara.'
        },
        { name: 'keywords', content: 'wisata bahari indonesia, pantai, diving, snorkeling, pulau, destinasi wisata, raja ampat, bunaken, labuan bajo, gili trawangan' }
      ],
      link: [
        { rel: 'icon', type: 'image/x-icon', href: '/favicon.ico' },
        // Typography: Poppins (Headings) + IBM Plex Sans (Body) - Google Fonts
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: '' },
        { rel: 'stylesheet', href: 'https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=IBM+Plex+Sans:wght@400;600&display=swap' }
      ]
    },
    pageTransition: {
      name: 'page',
      mode: 'out-in'
    }
  },
  runtimeConfig: {
    public: {
      apiBase: process.env.API_BASE_URL || 'http://localhost:8000/api'
    }
  }
})