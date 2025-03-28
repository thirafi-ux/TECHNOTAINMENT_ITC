import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                'purple-primary': '#7c5cff',
                'purple-secondary': '#6a4aff',
                'blue-primary': '#072d44',
                'blue-secondary': '#064469',
                'blue-tertiary': '#5790ab',
                'blue-quaternary': '#9ccddb',
                'blue-quinary': '#d0d7e1',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [],
};
