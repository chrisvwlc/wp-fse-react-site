/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './templates/**/*.html',
    './templates/**/**/*.html',
    './template-parts/**/**/*.php',
    './template-parts/**/*.php',
    './template-parts/*.php',
    './template-parts/**/*.html',
    './assets/js/**/*.js',
    './wp-content/themes/rcc2025/**/*.php',
    './wp-content/themes/rcc2025/**/*.html',
    './wp-content/themes/rcc2025/**/*.js'
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}

