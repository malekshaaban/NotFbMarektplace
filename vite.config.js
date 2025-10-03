import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js',
                'resources/css/login.css','resources/js/login.js',
                'resources/css/register.css','resources/js/register.js',  
                'resources/css/cart.css','resources/js/cart_UI.js',
                'resources/css/products/create.css','resources/js/products/create.js','resources/js/feed.js',
            'resources/css/checkout.css', 'resources/js/checkout.js'],
            refresh: true,
        }),
    ],
});
