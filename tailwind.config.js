import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php', './app/View/**/*.php', './resources/js/**/*.js'],

    theme: {
        extend: {
            colors: {
                // From the logo: navy-800 and leaf-500 are its exact colours.
                // Use leaf-600 or darker behind white text.
                navy: {
                    50: '#f2f6fa',
                    100: '#e0e9f2',
                    200: '#bfd0e2',
                    300: '#93aeca',
                    500: '#4a6f99',
                    600: '#2b527f',
                    700: '#143c6b',
                    800: '#002753',
                    900: '#001b3b',
                },
                leaf: {
                    50: '#eff8f0',
                    100: '#d8eedb',
                    300: '#8acb95',
                    500: '#238c34',
                    600: '#1b7329',
                    700: '#155a20',
                },
            },
            fontFamily: {
                sans: ['"Figtree Variable"', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
