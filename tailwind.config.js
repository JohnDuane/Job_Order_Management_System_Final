import defaultTheme from 'tailwindcss/defaultTheme';
import colors from 'tailwindcss/colors';
import forms from '@tailwindcss/forms';

const pageText = (color) => `var(--page-text, ${color})`;
const grayText = (palette) => Object.fromEntries(
    Object.entries(palette).map(([shade, color]) => [shade, pageText(color)]),
);

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/**/*.php',
    ],

    theme: {
        extend: {
            textColor: {
                black: pageText(colors.black),
                gray: grayText(colors.gray),
                zinc: grayText(colors.zinc),
                stone: grayText(colors.stone),
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};