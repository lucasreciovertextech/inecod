/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.css',
        './app/View/Components/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                inecod: {
                    black: '#0F172A',
                    navy: '#0F2942',
                    'navy-light': '#1A3A5C',
                    blue: '#0E7490',
                    'blue-dark': '#0A5A6E',
                    'blue-light': '#CCE8F0',
                    teal: '#0891B2',
                    muted: '#E8EDF2',
                    slate: '#475569',
                    yellow: '#155E75',
                    'black-soft': '#1E293B',
                    accent: '#0E7490',
                    border: '#94A3B8',
                },
                surface: {
                    DEFAULT: '#E8EDF2',
                    card: '#ffffff',
                    muted: '#F1F5F9',
                    header: '#0F2942',
                },
                border: {
                    DEFAULT: '#94A3B8',
                },
            },
            boxShadow: {
                card: '0 1px 3px 0 rgb(15 41 66 / 0.08), 0 1px 2px -1px rgb(15 41 66 / 0.06)',
            },
        },
    },
    plugins: [],
};
