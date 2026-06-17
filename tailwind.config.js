import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    navy:  { 900: '#0c1a3a', 800: '#0f2557', 700: '#152d6b' },
                    teal:  { 800: '#115e6e', 700: '#147d8a', 600: '#0d9488' },
                },
            },
        },
    },

    plugins: [forms],
};
