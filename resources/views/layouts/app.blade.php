<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masjid Activity Manager</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @if (session('success'))
                <div class="max-w-7xl mx-auto px-4 mt-4">
                    <div class="bg-green-100 text-green-800 px-4 py-3 rounded">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="max-w-7xl mx-auto px-4 mt-4">
                    <div class="bg-red-100 text-red-800 px-4 py-3 rounded">{{ session('error') }}</div>
                </div>
            @endif

            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>

            <footer class="text-center text-sm text-gray-500 py-8">
                IIUM Gombak Masjid Activity Manager
            </footer>
        </div>
    </body>
</html>