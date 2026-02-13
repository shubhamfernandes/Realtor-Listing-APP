<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

            <title inertia>Laravel</title>

            @routes
            @vite(['resources/css/app.css', 'resources/js/app.js'])
            @inertiaHead
        </head>
    <body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-300">
        @inertia
    </body>
</html>
