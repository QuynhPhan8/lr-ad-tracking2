import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import colors from 'tailwindcss/colors';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            zIndex: {
                '999': '999',
                '998': '998',
                '1000': '1000'
            },
            colors: {
                transparent: 'transparent',
                current: 'currentColor',
                heading: '#012970',
                primary: colors.blue,
                success: colors.emerald,
                danger: colors.rose,
                warning: colors.amber,
                info: colors.cyan,
            },
            width: {
                '18': '4.5rem', // 72px
            },
            fontSize: {
                sm: '14px', // chỉnh text-sm từ 12px lên 14px
                base: '14px',
            }
        },
    },

    plugins: [forms, typography],
};
