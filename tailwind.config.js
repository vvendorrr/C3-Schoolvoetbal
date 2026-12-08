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
            // Voorjaarskleuren: zacht, goed leesbaar, niet te fel.
            colors: {
                room: '#FBF8F0',
                inkt: '#24332B',
                gras: {
                    50: '#F1F8F2', 100: '#DDEEE0', 200: '#BDDDC4', 300: '#9ACDA6', 400: '#7FBF8E',
                    500: '#5BA56F', 600: '#44895A', 700: '#35704A', 800: '#2B5A3D', 900: '#1F3F2C',
                },
                lucht: {
                    50: '#EFF8FC', 100: '#DCEFF8', 200: '#B9DEF0', 400: '#85C0E0',
                    500: '#5FADD3', 600: '#4592B8', 700: '#35769A',
                },
                bloesem: {
                    50: '#FDF2F5', 100: '#FBE4EA', 200: '#F6CBD7', 400: '#EDA3B8',
                    500: '#E58AA3', 600: '#D06A88', 700: '#B04C6A',
                },
                zon: {
                    50: '#FFFAEB', 100: '#FFF1C7', 200: '#FCE594', 400: '#F2C94C', 500: '#E3B52E',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                body: ['Nunito', ...defaultTheme.fontFamily.sans],
                display: ['Fredoka', 'Nunito', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                zacht: '0 1px 0 rgba(31,63,44,.04), 0 10px 28px -14px rgba(31,63,44,.25)',
            },
        },
    },

    plugins: [forms],
};
