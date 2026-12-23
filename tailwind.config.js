import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                green: {
                    50: '#F0F8FB',
                    100: '#DCEEF5',
                    200: '#B9DDEB',
                    300: '#8FC8DD',
                    400: '#66B2CF',
                    500: '#4AA5C4',
                    600: '#3C9DBE',
                    700: '#3497B8',
                    800: '#2A7B96',
                    900: '#1F5C70',
                },
            },
        },
    },

    plugins: [forms],
};