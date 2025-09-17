import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './node_modules/flowbite/**/*.js'
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'ceama-dark': '#0a1815',
                'ceama-green-light': '#64aa46',
                'ceama-green-dark': '#024030',
                'ceama-green-hover': '#1b5e20',
                'ceama-green-hover-dark': '#218657',
            },
            screens: {
                xxsm: '320px',
                xsm: '425px',
            },
        },
    },
    plugins: [
        require('flowbite/plugin'),
        require('@tailwindcss/typography')
    ]
};
