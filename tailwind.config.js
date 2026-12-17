/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./index.html', './js/**/*.js'],
  theme: {
    extend: {
      colors: {
        navy: { 950: '#07142b', 900: '#0b1f3f', 800: '#11295a', 700: '#183a7a', 600: '#1f4d9e' },
        sky: { 50: '#f2f7ff', 100: '#e3eefd', 200: '#c7dcfa', 400: '#6aa3ee', 500: '#3b82e6' }
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif']
      }
    }
  },
  plugins: []
};
