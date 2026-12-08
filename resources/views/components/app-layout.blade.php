@props(['header'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Netflix Clone') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #141414; 
            color: white; 
            font-family: 'Inter', sans-serif;
        }
        
        body.light {
            background-color: #f9fafb;
            color: #111827;
        }
        
        body.light .bg-netflix-black { background-color: #ffffff; }
        body.light .text-white { color: #111827; }
    </style>
</head>
<body class="antialiased min-h-screen bg-netflix-black">
    <div class="min-h-screen bg-netflix-black">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @if ($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
