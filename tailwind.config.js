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
                sans: ['"Plus Jakarta Sans"', '"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
                jmm: {
                    50: '#eef0fb',
                    100: '#dfe2f7',
                    200: '#c4c9f0',
                    300: '#9ea6e5',
                    400: '#747dd8',
                    500: '#535bc8',
                    600: '#353b96',
                    700: '#2d327f',
                    800: '#272b69',
                    900: '#222656',
                    950: '#151737',
                },
            },
            boxShadow: {
                card: '0 1px 3px 0 rgba(15, 23, 42, 0.05), 0 1px 2px -1px rgba(15, 23, 42, 0.04)',
                'card-hover': '0 16px 32px -10px rgba(34, 38, 86, 0.14), 0 4px 12px -4px rgba(15, 23, 42, 0.06)',
            },
        },
    },
    plugins: [],
};
