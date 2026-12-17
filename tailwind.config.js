/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.{vue,js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
        serif: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
      },
      colors: {
        primary: '#A32136',
        kjpa: {
          burgundy: '#A32136',
          'burgundy-hover': '#871B2C',
          'burgundy-deep': '#651D2A',
          'burgundy-bar': '#211215',
          espresso: '#201A1D',
          cream: '#F9F6F1',
          border: '#E8E1D9',
          ink: '#1D191A',
          muted: '#665C60',
        },
      },
    },
  },
  plugins: [],
}
