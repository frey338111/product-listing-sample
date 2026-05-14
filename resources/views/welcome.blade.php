<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Product Listing') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-50 font-sans text-gray-950 antialiased">
        <div
            id="homepage-app"
            data-is-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
            data-login-url="{{ route('login') }}"
            data-logout-url="{{ route('logout') }}"
        ></div>
    </body>
</html>
