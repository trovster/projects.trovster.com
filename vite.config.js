import jigsaw from '@tighten/jigsaw-vite-plugin'
import { defineConfig } from 'vite'

export default defineConfig({
  // Relative, so the stylesheets find their fonts in a sub-folder of trovster.github.io as well as on the custom domain.
  base: './',
  plugins: [
    jigsaw({
      input: [
        'resources/css/project-themes.css',
        'resources/css/projects.css',
        'resources/js/favicon.js',
        'resources/js/screenshots.js',
        'resources/js/theme.js'
      ],
      refresh: {
        files: ['config*.php', 'bootstrap.php', 'source/**/*.{md,php}', 'resources/views/**', 'resources/icons/**', 'src/**']
      }
    })
  ]
})
