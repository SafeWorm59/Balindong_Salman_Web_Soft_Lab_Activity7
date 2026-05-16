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
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // balanced dark/light theme
skyblue: {
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                },
                glass: {
                    bg: 'rgba(255,255,255,0.15)',
                    border: 'rgba(255,255,255,0.25)',
                    shadow: '0 25px 45px -10px rgba(0,0,0,0.1)',
                },
                primary: {
                    DEFAULT: '#0ea5e9', // sky-500
                    light: '#38bdf8',
                    dark: '#0284c7',
                },
                surface: {
                    light: 'rgba(255,255,255,0.9)',
                    DEFAULT: 'rgba(255,255,255,0.7)',
                    dark: 'rgba(30,41,59,0.8)',
                },
            },
            backgroundImage: {
                // dark gradient for depth
                'animated-gradient': 'linear-gradient(135deg,#0f172a,#1e293b,#334155,#475569)',
                'gradient-radial': 'radial-gradient(ellipse at 50% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%)',
            },
            animation: {
                'slow-spin': 'spin 10s linear infinite',
                'bounce-slow': 'bounce 2s infinite',
                'fade-in': 'fadeIn 0.5s ease-out forwards',
                'gradient-bg': 'gradient 20s ease infinite',
                'float': 'float 6s ease-in-out infinite',
                'pulse-glow': 'pulseGlow 4s ease-in-out infinite',
                'shimmer': 'shimmer 8s ease-in-out infinite',
                'aurora': 'aurora 15s ease-in-out infinite',
                'drift': 'drift 12s ease-in-out infinite',
                'blob': 'blob 7s infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                gradient: {
                    '0%,100%': { 'background-size': '400% 400%', 'background-position': '0% 50%' },
                    '50%': { 'background-position': '100% 50%' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
                pulseGlow: {
                    '0%, 100%': { opacity: '0.3' },
                    '50%': { opacity: '0.6' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-1000px 0' },
                    '100%': { backgroundPosition: '1000px 0' },
                },
                aurora: {
                    '0%, 100%': { opacity: '0.2', transform: 'translateX(-100px)' },
                    '50%': { opacity: '0.4', transform: 'translateX(100px)' },
                },
                drift: {
                    '0%, 100%': { transform: 'translateX(0px) translateY(0px)' },
                    '25%': { transform: 'translateX(50px) translateY(-20px)' },
                    '50%': { transform: 'translateX(0px) translateY(20px)' },
                    '75%': { transform: 'translateX(-50px) translateY(-20px)' },
                },
                blob: {
                    '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                    '25%': { transform: 'translate(20px, -50px) scale(1.1)' },
                    '50%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                    '75%': { transform: 'translate(50px, 50px) scale(1.05)' },
                },
            },
        },
    },

    plugins: [forms],
};
