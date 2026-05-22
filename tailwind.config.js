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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                uncial: ['"Uncial Antiqua"', 'serif'],
            },
            animation: {
                spinOnce: 'spinOnce 0.7s linear',
                bounceOnce: 'bounceOnce 1s ease-out',
                heartbeat: 'heartbeat 1.8s ease-in-out 2',
                spinner: 'spinner 1.5s linear infinite',
                shake: 'shake 0.4s ease-in-out'
            },

            blur: {
                custom: '2px',
            },
            backdropBlur: {
                xs: '2px',
                sm: '4px',
                md: '8px',
                lg: '12px',
            },

            boxShadow: {
                'blur-soft': '0 0 20px rgba(0, 0, 0, 0.2)',
                'text-sm': '1px 1px 1px rgba(0, 0, 0, 0.6)',
            },
            borderWidth: {
                none: '0px',
            },
            keyframes: {
                spinOnce: {
                    '0%': { transform: 'rotate(0deg)' },
                    '100%': { transform: 'rotate(360deg)' },
                },
                bounceOnce: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-30px)' },
                },
                heartbeat: {
                    '0%, 100%': { transform: 'scale(1)' },
                    '30%': { transform: 'scale(1.2)' },
                    '60%': { transform: 'scale(0.9)' },
                },
                shake: {
                    '0%, 100%': { transform: 'translateX(0)' },
                    '25%': { transform: 'translateX(-5px)' },
                    '50%': { transform: 'translateX(5px)' },
                    '75%': { transform: 'translateX(-3px)' },
                },
                spinner: {
                    '0%': { transform: 'rotate(0deg)' },
                    '100%': { transform: 'rotate(360deg)' },
                },

            },
            height: {
                '1/10': '10%',
                '2/10': '20%',
                '3/10': '30%',
                '4/10': '40%',
                '5/10': '50%',
                '6/10': '60%',
                '7/10': '70%',
                '8/10': '80%',
                '9/10': '90%',
                '10/10': '100%',
            },
            width: {
                '1/10': '10%',
                '2/10': '20%',
                '3/10': '30%',
                '4/10': '40%',
                '5/10': '50%',
                '6/10': '60%',
                '7/10': '70%',
                '8/10': '80%',
                '9/10': '90%',
                '10/10': '100%',
            },
        },
    },
    plugins: [
        function ({ addUtilities }) {
            addUtilities({
                '.text-shadow': {
                    'text-shadow': '2px 2px 5px black',
                },
                '.text-shadow-sm': {
                    'text-shadow': '1px 1px 3px black',
                },
                '.text-shadow-lg': {
                    'text-shadow': '3px 3px 7px black',
                }
            });
        }
    ],
};
