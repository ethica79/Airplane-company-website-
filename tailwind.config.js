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
                'airline-blue': {
                    50: '#f0f7ff',
                    100: '#e0eefe',
                    200: '#bae0fe',
                    300: '#83cafd',
                    400: '#44acfb',
                    500: '#188ef3',
                    600: '#0871e7',
                    700: '#0659d4',
                    800: '#0a4aac',
                    900: '#0e418a',
                    950: '#0b2857',
                },
                'airline-accent': {
                    300: '#ffd28a',
                    400: '#ffc05c',
                    500: '#ffab2e',
                    600: '#ff9800',
                },
                'airline-dark': {
                    800: '#1e293b',
                    900: '#0f172a',
                },
                'airline-light': {
                    50: '#f8fafc',
                    100: '#f1f5f9',
                },
            },
            boxShadow: {
                'airline': '0 4px 12px rgba(11, 40, 87, 0.08)',
                'airline-lg': '0 10px 25px -5px rgba(11, 40, 87, 0.1), 0 8px 10px -6px rgba(11, 40, 87, 0.1)',
            },
            borderRadius: {
                'airline': '0.625rem',
            },
        },
    },

    plugins: [forms],
};
