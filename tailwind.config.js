/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./assets/**/*.js",
    "./templates/**/*.html.twig",
  ],
  theme: {
    extend: {
      colors: {
                cream:   '#F4EEE3',
                sable:   '#E3D4BB',
                or:      '#A8834A',
                orclair: '#C9A66B',
                espresso:'#3B2E22',
                ivoire:  '#FAF7F1',
            },
            fontFamily: {
                display: ['"Cormorant Garamond"', 'serif'],
                sans: ['"Jost"', 'sans-serif'],
            },
    },
  },
  plugins: [],
}
