/**** Tailwind CSS Config ****/
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './resources/css/**/*.css',
  ],
  theme: {
      extend: {
        keyframes: {
          // Animated border movement
          'border-move-x': {
            '0%': { transform: 'translateX(-100%)' },
            '100%': { transform: 'translateX(100%)' },
          },
          'border-move-x-reverse': {
            '0%': { transform: 'translateX(100%)' },
            '100%': { transform: 'translateX(-100%)' },
          },
          'border-move-y': {
            '0%': { transform: 'translateY(-100%)' },
            '100%': { transform: 'translateY(100%)' },
          },
          'border-move-y-reverse': {
            '0%': { transform: 'translateY(100%)' },
            '100%': { transform: 'translateY(-100%)' },
          },

          fadeText: {
            '0%, 20%': { opacity: '1', transform: 'translateY(0)' },
            '25%, 100%': { opacity: '0', transform: 'translateY(-100%)' },
          },
         hirePulse: {
            '0%, 100%': { 
              transform: 'scale(1)', 
              textShadow: '0 0 0px rgba(2, 127, 130, 0)'
            },
            '50%': { 
              transform: 'scale(1.1)', 
              textShadow: '0 0 7px rgba(2, 127, 130, 0.5)'
            },
          },
        },
        animation: {
          'border-move-x': 'border-move-x 3s linear infinite',
          'border-move-x-reverse': 'border-move-x-reverse 3s linear infinite',
          'border-move-y': 'border-move-y 3s linear infinite',
          'border-move-y-reverse': 'border-move-y-reverse 3s linear infinite',
          fadeText: 'fadeText 6s linear infinite',
          hirePulse: 'hirePulse 6s ease-in-out infinite',
        },
        fontFamily: {
            "galano" : ['"Galano Grotesque Alt"', 'sans-serif'],
        },
      },
    },
  plugins: [],
};
