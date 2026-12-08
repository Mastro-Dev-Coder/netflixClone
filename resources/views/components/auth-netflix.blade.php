<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Netflix Clone') }} - Accedi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #141414; 
            color: white; 
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-netflix-black min-h-screen flex flex-col">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 bg-gradient-to-b from-black/90 to-transparent px-8 py-5">
        <a href="{{ url('/') }}" class="text-netflix-red text-3xl md:text-4xl font-black tracking-tighter hover:scale-105 transition-transform duration-200">
            NETFLIX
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
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 text-sm">
                <a href="#" class="hover:text-gray-400 transition-colors">Audio e Sottotitoli</a>
                <a href="#" class="hover:text-gray-400 transition-colors">Media Center</a>
                <a href="#" class="hover:text-gray-400 transition-colors">Privacy</a>
                <a href="#" class="hover:text-gray-400 transition-colors">Contattaci</a>
                <a href="#" class="hover:text-gray-400 transition-colors">Centro assistenza</a>
                <a href="#" class="hover:text-gray-400 transition-colors">Note legali</a>
            </div>
            <button class="border border-gray-600 px-3 py-1.5 text-gray-500 hover:text-gray-400 transition-colors text-sm">
                Codice servizio
            </button>
            <p class="mt-4 text-xs text-gray-600">&copy; 2026 Netflix, Inc.</p>
        </div>
    </footer>
</body>
</html>
