/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/View/Components/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                rose: { 50: '#fff5f7', 100: '#ffe8ee', 500: '#c76f8b', 600: '#aa536f' },
                ink: '#433843',
            },
            fontFamily: { sans: ['Nunito Sans', 'ui-sans-serif', 'system-ui'] },
        },
    },
    plugins: [],
};
