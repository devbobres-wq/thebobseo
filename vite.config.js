import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/bootstrap.min.css',
        'resources/css/all.min.css',
        'resources/css/animate.css',
        'resources/css/magnific-popup.css',
        'resources/css/meanmenu.css',
        'resources/css/swiper-bundle.min.css',
        'resources/css/nice-select.css',
        'resources/css/flaticon.css',
        'resources/css/main.css',
      ],
      refresh: true,
    }),
  ],
})
