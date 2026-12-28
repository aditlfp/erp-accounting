import { readFileSync } from 'node:fs';
import postcss from 'postcss';
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: ['erp-nav-group'],
    theme: {
        extend: {
            colors: {
                // The existing templates use ink for both the canvas and text on solid buttons.
                ink: '#f1f5f8',
                surface: '#fcfdfe',
                slate: {
                    50: '#f5f8fa', 100: '#e9eff3', 200: '#d6e0e6', 300: '#80929f',
                    400: '#586c7a', 500: '#506472', 600: '#405463', 700: '#304452', 900: '#152733',
                },
                blue: {
                    50: '#e4f4f7', 200: '#a4d5de', 500: '#008299',
                    600: '#006b80', 700: '#00566a', 800: '#064759',
                },
                red: { 50: '#fff1ef', 100: '#ffe2de', 200: '#f1b8b2', 500: '#c13831', 600: '#b4231b', 700: '#991e18' },
                emerald: { 500: '#158447', 600: '#12723d', 700: '#106a39' },
                green: { 600: '#12723d' },
            },
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Segoe UI Variable', 'Segoe UI', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [
        forms,
        function erpWorkspace({ addBase, theme }) {
            // Tailwind v3 scans relative imports to register PostCSS watch dependencies.
            // @import './erp-workspace.css'
            const styles = readFileSync('./erp-workspace.css', 'utf8');
            addBase(postcss.parse(styles, { from: 'erp-workspace.css' }).nodes);
            addBase({
                'html input:is([type="checkbox"], [type="radio"]):checked': {
                    backgroundColor: theme('colors.blue.600'),
                },
            });
        },
    ],
};
