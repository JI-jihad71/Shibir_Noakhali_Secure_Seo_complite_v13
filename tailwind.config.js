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
            'xxs': '320px',  /* iPhone 6/SE (1st gen) — 320px wide */
            'xs':  '375px',  /* iPhone 6/7/8/X/SE2/Pixel 4 — 375px */
            'sm':  '640px',  /* Small tablets */
            'md':  '768px',  /* Tablets / iPad */
            'lg':  '1024px', /* Small desktops / iPad Pro */
            'xl':  '1280px', /* Desktop */
            '2xl': '1536px', /* Wide desktop */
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
                'display-md': ['48px', { lineHeight: '1.15', letterSpacing: '0px' }],
                'display-sm': ['36px', { lineHeight: '1.2', letterSpacing: '0px' }],
                heading: ['26.67px', { lineHeight: '1.25', letterSpacing: '0px' }],
                subheading: ['20px', { lineHeight: '1.3', letterSpacing: '0px' }],
                'body-lg-loose': ['18.25px', { lineHeight: '28.8px', letterSpacing: '0px' }],
                'body-lg': ['18.25px', { lineHeight: '1.5', letterSpacing: '0px' }],
                'body-md': ['14.6px', { lineHeight: '1.5', letterSpacing: '0px' }],
                caption: ['12px', { lineHeight: '1.4', letterSpacing: '0px' }],
            },
            boxShadow: {
                none: 'none',
                xs: '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
            },
        },
    },

    plugins: [forms],
};
