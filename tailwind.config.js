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
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                sentria: {
                    blue: '#526FE5',
                    purple: '#8565DB',
                    background: '#EEF2FF',
                    surface: '#FFFFFF',
                    text: '#26345C',
                    muted: '#8791AD',

                    income: '#21966B',
                    'income-soft': '#DFF5ED',

                    expense: '#D65B7A',
                    'expense-soft': '#FCE5EC',

                    transfer: '#526FE5',
                    'transfer-soft': '#DCEBFF',
                },
            },

            boxShadow: {
                clay: '8px 8px 18px rgba(112, 125, 180, 0.12), -8px -8px 18px rgba(255, 255, 255, 0.9)',
                'clay-hover': '10px 10px 22px rgba(112, 125, 180, 0.16), -8px -8px 20px rgba(255, 255, 255, 0.95)',
                'clay-inset': 'inset 4px 4px 9px rgba(112, 125, 180, 0.08), inset -4px -4px 9px rgba(255, 255, 255, 0.85)',
            },
        },
    },

    plugins: [forms],
};
