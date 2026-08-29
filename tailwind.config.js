import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        screens: {
            'sm': '375px',
            'md': '768px',
            'lg': '1024px',
            'xl': '1280px',
            '2xl': '1440px',
        },
        extend: {
            colors: {
                primary: '#FFFFFF',
                accent: '#114575',
                'accent-1': '#00B3F1',
                'accent-2': '#E93E3F',
                surface: '#E0F2FE',
                'surface-alt': '#D0E7FF',
                'on-primary': '#082F54',
                'neutral-1': '#EEF6FF',
                'neutral-2': '#999999',
                info: '#212529',
                hairline: '#000000',
            },
            borderRadius: {
                none: '0px',
                xs: '10px',
                sm: '12px',
                md: '15px',
                lg: '20px',
            },
            spacing: {
                xxs: '4px',
                xs: '8px',
                sm: '12px',
                md: '16px',
                lg: '20px',
                xl: '24px',
                xxl: '32px',
                xxxl: '36px',
                section: '40px',
                band: '44px',
            },
            fontFamily: {
                body: ['SolaimanLipi', 'Hind Siliguri', 'Noto Sans Bengali', ...defaultTheme.fontFamily.sans],
                display: ['AbuSayed', 'SolaimanLipi', 'Hind Siliguri', 'Noto Serif Bengali', ...defaultTheme.fontFamily.sans],
                sans: ['SolaimanLipi', 'Hind Siliguri', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'display-xl': ['82.26px', { lineHeight: '1.1', letterSpacing: '0px' }],
                'display-lg': ['79.35px', { lineHeight: '1.05', letterSpacing: '0px' }],
                'display-md': ['67.73px', { lineHeight: '1.2', letterSpacing: '0px' }],
                'display-sm': ['47.10px', { lineHeight: '1.2', letterSpacing: '0px' }],
                'display-sm-loose': ['47.10px', { lineHeight: '1.5', letterSpacing: '0px' }],
                'heading': ['33.79px', { lineHeight: '1.5', letterSpacing: '0px' }],
                'body-xl': ['25.20px', { lineHeight: '1.35', letterSpacing: '0px' }],
                'body-lg-loose': ['19.67px', { lineHeight: '1.5', letterSpacing: '0px' }],
                'body-lg': ['19.67px', { lineHeight: '1.2', letterSpacing: '0px' }],
                'body-lg-2': ['19.67px', { lineHeight: '1.3', letterSpacing: '0px' }],
                'body-md': ['16.09px', { lineHeight: '1.5', letterSpacing: '0px' }],
                'body-md-tight': ['16.09px', { lineHeight: '1.2', letterSpacing: '0px' }],
                'button': ['13.79px', { lineHeight: '1.5', letterSpacing: '0px' }],
                'caption': ['10.32px', { lineHeight: '1.2', letterSpacing: '0px' }],
            },
            boxShadow: {
                'focus-primary': '0 0 0 0.2rem rgba(17, 69, 117, 0.25)',
                'focus-success': '0 0 0 0.2rem rgba(18, 161, 109, 0.25)',
                'focus-danger': '0 0 0 0.2rem rgba(161, 47, 31, 0.25)',
            }
        },
    },

    plugins: [forms],
};
