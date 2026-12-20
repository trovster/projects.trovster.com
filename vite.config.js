import jigsaw from '@tighten/jigsaw-vite-plugin'
import { defineConfig } from 'vite'

export default defineConfig({
  plugins: [
    jigsaw({
      input: [
        'source/_assets/css/project-themes.css',
        'source/_assets/css/projects.css',
        'source/_assets/js/favicon.js',
        'source/_assets/js/screenshots.js',
        'source/_assets/js/theme.js'
      ],
      refresh: true
    })
  ]
})
