import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                kasku: {
                    50: '#EBF7F3',
                    100: '#D1ECE3',
                    500: '#249B7B',
                    600: '#0F7E62',
                    700: '#0C664F',
                },
            },
        },
    },
    plugins: [],
};
