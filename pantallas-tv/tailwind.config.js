import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', ...defaultTheme.fontFamily.sans],
      },
      colors: {
        oxford: {
          50:  '#f3f6fb',
          100: '#e8edf7',
          200: '#cbd8ef',
          300: '#a6bce4',
          400: '#7b99d6',
          500: '#5877c6',
          600: '#3f59ab',
          700: '#2f4385',
          800: '#23325f',
          900: '#141e33', // Oxford base
          950: '#0b1220',
        },
        mist: {
          50: '#f7f8fa',
          100:'#eef1f5',
          200:'#e2e7ee',
          300:'#cfd7e3',
          400:'#a9b6c8',
          500:'#7b8aa3',
          600:'#55647b',
          700:'#3e4b61',
          800:'#2b3546',
          900:'#1c2330',
        }
      },
      boxShadow: {
        soft: '0 10px 30px rgba(15, 23, 42, 0.08)',
        soft2: '0 12px 40px rgba(15, 23, 42, 0.10)',
        insetSoft: 'inset 0 1px 0 rgba(255,255,255,0.6)',
      },
      borderRadius: {
        xl2: '1rem',
        xl3: '1.25rem',
      }
    },
  },

  plugins: [forms],
};
