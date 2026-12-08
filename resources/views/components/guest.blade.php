@props([])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Netflix Clone') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . App\Models\Setting::getValue('favicon_url')) }}"
        type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ App\Models\Setting::getValue('primary_color', '#E50914') }};
            --secondary-color: {{ App\Models\Setting::getValue('secondary_color', '#141414') }};
            --primary-hover: {{ App\Models\Setting::getValue('primary_color', '#E50914') }};
        }

        .bg-primary {
            background-color: var(--primary-color);
        }

        .text-primary {
            color: var(--primary-color);
        }

        .border-primary {
            border-color: var(--primary-color);
        }

        .bg-netflix-red {
            background-color: var(--primary-color) !important;
        }

        .text-netflix-red {
            color: var(--primary-color) !important;
        }

        .border-netflix-red {
            border-color: var(--primary-color) !important;
        }

        .hover\:bg-netflix-red:hover {
            background-color: var(--primary-hover);
        }

        .hover\:text-netflix-red:hover {
            color: var(--primary-color) !important;
        }

        .hover\:bg-netflix-red-hover:hover {
            background-color: var(--primary-color) !important;
            filter: brightness(1.1);
        }

        body {
            background-color: var(--secondary-color);
            color: white;
            font-family: 'Inter', sans-serif;
        }

        body.light {
            background-color: #f9fafb;
            color: #111827;
        }

        body.light .bg-netflix-dark {
            background-color: #ffffff;
        }

        body.light .text-white {
            color: #111827;
        }
    </style>
</head>

<body class="antialiased min-h-screen bg-netflix-black flex flex-col">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 bg-gradient-to-b from-black/90 to-transparent px-8 py-5">
        <a href="{{ url('/') }}"
            class="text-netflix-red text-3xl md:text-4xl font-black tracking-tighter hover:scale-105 transition-transform">
            {{ App\Models\Setting::getValue('site_name', 'NETFLIX') }}
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center px-4 py-20">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-8 px-4 text-gray-500 text-sm bg-netflix-black">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <a href="#" class="hover:text-gray-400">Audio e Sottotitoli</a>
                <a href="#" class="hover:text-gray-400">Media Center</a>
                <a href="#" class="hover:text-gray-400">Privacy</a>
                <a href="#" class="hover:text-gray-400">Contattaci</a>
                <a href="#" class="hover:text-gray-400">Centro assistenza</a>
                <a href="#" class="hover:text-gray-400">Note legali</a>
            </div>
            <button class="border border-gray-600 px-3 py-1.5 text-gray-500 text-sm">Codice servizio</button>
            <p class="mt-4 text-xs text-gray-600">&copy; 2026 Netflix, Inc.</p>
        </div>
    </footer>
</body>

</html>
