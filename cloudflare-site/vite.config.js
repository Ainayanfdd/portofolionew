import { resolve } from 'node:path'
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [
    react(),
    tailwindcss(),
  ],

  build: {
    rolldownOptions: {
      input: {
        main: resolve(
          import.meta.dirname,
          'index.html',
        ),

        documentManagement: resolve(
          import.meta.dirname,
          'projects/document-management/index.html',
        ),

        geoportalMobile: resolve(
          import.meta.dirname,
          'projects/geoportal-mobile/index.html',
        ),

        bookRental: resolve(
          import.meta.dirname,
          'projects/book-rental/index.html',
        ),

        laporaja: resolve(
          import.meta.dirname,
          'projects/laporaja/index.html',
        ),
      },
    },
  },
})