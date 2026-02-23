/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'meta-dark': '#0F172A',
        'meta-indigo': '#6366F1',
        'meta-emerald': '#10B981',
      }
    },
  },
  plugins: [],
}