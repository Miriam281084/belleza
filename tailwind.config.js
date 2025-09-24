/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                'spa-pink': '#f472b6',
                'spa-purple': '#c084fc',
            }
        },
    },
    plugins: [],
}