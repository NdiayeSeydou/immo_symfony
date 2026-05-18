/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './templates/**/*.html.twig',
    './assets/**/*.js',
    './assets/styles/tailwind.css',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#eff6ff',
          100: '#dbeafe',
          500: '#2563eb',
          600: '#1d4ed8',
          700: '#1e40af',
        },
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 4px 24px -4px rgba(37, 99, 235, 0.12), 0 2px 8px -2px rgba(15, 23, 42, 0.06)',
      },
    },
  },
  plugins: [require('daisyui')],
  daisyui: {
    themes: [
      {
        immo: {
          primary: '#2563eb',
          secondary: '#1e40af',
          accent: '#3b82f6',
          neutral: '#1e293b',
          'base-100': '#ffffff',
          info: '#0ea5e9',
          success: '#16a34a',
          warning: '#eab308',
          error: '#dc2626',
        },
      },
    ],
  },
};
