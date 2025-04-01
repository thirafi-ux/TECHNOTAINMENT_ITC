import defaultTheme from "tailwindcss/defaultTheme";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    safelist: [
        "bg-blue-500",
        "bg-yellow-500",
        "bg-red-500",
        "bg-green-500",
        "bg-purple-500",
        "bg-yellow-100",
        "hover:bg-green-100",
        "hover:bg-purple-100",
        "hover:bg-yellow-100",
    ],
    theme: {
        extend: {
            colors: {
                "purple-primary": "#7c5cff",
                "purple-secondary": "#6a4aff",
                "blue-primary": "#072d44",
                "blue-secondary": "#064469",
                "blue-tertiary": "#5790ab",
                "blue-quaternary": "#9ccddb",
                "blue-quinary": "#d0d7e1",
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [require("@tailwindcss/typography")],
};
