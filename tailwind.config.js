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

            // ========================================
            // Z-INDEX CONFIGURATION
            // ========================================
            zIndex: {
                // Base layers
                'base': '0',
                'elevated': '10',

                // Navigation layers
                'sidebar': '1000',
                'navigation': '2000',

                // Header layer
                'header': '3000',

                // Dropdown layer
                'dropdown': '4000',

                // Modal layers
                'modal-overlay': '5000',
                'modal': '5001',
                'modal-content': '5002',

                // Tooltip layer
                'tooltip': '6000',

                // Toast layer (maximum)
                'toast': '9999',
            },
        },
    },

    plugins: [forms],
};
