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
    <style>
        :root {
            --primary-color: {{ App\Models\Setting::getValue('primary_color', '#E50914') }};
            --secondary-color: {{ App\Models\Setting::getValue('secondary_color', '#141414') }};
            --primary-hover: {{ App\Models\Setting::getValue('primary_color', '#E50914') }};
        }

        /* Primary color - Backgrounds */
        .bg-primary-color {
            background-color: var(--primary-color);
        }

        .bg-primary-hover:hover {
            background-color: var(--primary-hover);
        }

        /* Primary color - Text */
        .text-primary-color {
            color: var(--primary-color);
        }

        /* Primary color - Borders */
        .border-primary-color {
            border-color: var(--primary-color);
        }

        /* Netflix red override with dynamic color */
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
            background-color: var(--primary-hover) !important;
        }

        .hover\:text-netflix-red:hover {
            color: var(--primary-color) !important;
        }

        .focus\:border-netflix-red:focus {
            border-color: var(--primary-color) !important;
        }

        /* Secondary color - Backgrounds */
        .bg-netflix-black {
            background-color: var(--secondary-color) !important;
        }

        .bg-netflix-dark {
            background-color: var(--secondary-color) !important;
        }
    </style>
</head>

<body class="antialiased bg-netflix-black dark:bg-netflix-black">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 netflix-nav px-4 md:px-8 py-3 transition-all duration-300" id="navbar">
        <div class="flex items-center justify-between">
            <!-- Logo & Menu -->
            <div class="flex items-center space-x-6 md:space-x-10">
                <!-- Logo -->
                <a href="{{ url('/') }}"
                    class="text-netflix-red text-3xl md:text-4xl font-black tracking-tighter hover:scale-105 transition-transform duration-200">
                    NETFLIX
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-6 text-sm font-medium">
                    <a href="{{ route('home') }}"
                        class="hover-link text-white dark:text-white hover:text-gray-300 transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Home
                    </a>
                    <a href="{{ route('series') }}"
                        class="hover-link text-gray-300 dark:text-gray-300 hover:text-white transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Serie TV
                    </a>
                    <a href="{{ route('movies') }}"
                        class="hover-link text-gray-300 dark:text-gray-300 hover:text-white transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M4 8h3m10 0h3M4 12h16M4 16h3m10 0h3" />
                        </svg>
                        Film
                    </a>
                    <a href="{{ route('trending') }}"
                        class="hover-link text-gray-300 dark:text-gray-300 hover:text-white transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        Nuovi e Popolari
                    </a>
                    <a href="{{ route('mylist') }}"
                        class="hover-link text-gray-300 dark:text-gray-300 hover:text-white transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        La mia lista
                    </a>
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex items-center space-x-4 md:space-x-6">
                <!-- Theme Toggle -->
                <button id="theme-toggle"
                    class="text-white dark:text-white hover:text-gray-300 transition-colors p-2 rounded-lg hover:bg-gray-800 dark:hover:bg-gray-700">
                    <!-- Sun Icon (for dark mode) -->
                    <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6 hidden"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <!-- Moon Icon (for light mode) -->
                    <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- Search Icon -->
                <button class="text-white dark:text-white hover:text-gray-300 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                @auth
                    <!-- User Menu -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 cursor-pointer">
                            <div class="w-6 h-6 md:w-8 md:h-8 rounded overflow-hidden">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/0b/Netflix-avatar.png"
                                    class="w-full h-full object-cover" alt="Avatar">
                            </div>
                            <span class="hidden md:block text-sm text-white dark:text-white">{{ Auth::user()->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white dark:text-white"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            class="absolute right-0 mt-3 w-56 bg-netflix-dark dark:bg-netflix-dark border border-gray-800 dark:border-gray-700 rounded-md shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right">
                            <div class="py-1">
                                @if (Auth::user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="flex items-center px-4 py-2.5 text-sm text-gray-300 dark:text-gray-300 hover:bg-netflix-gray-dark hover:text-white transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                        </svg>
                                        Pannello Admin
                                    </a>
                                @endif
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2.5 text-sm text-gray-300 dark:text-gray-300 hover:bg-netflix-gray-dark hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Account
                                </a>
                                <hr class="border-gray-800 dark:border-gray-700 my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-gray-300 dark:text-gray-300 hover:bg-netflix-gray-dark hover:text-white transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Esci
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-netflix-red hover:bg-netflix-red-hover text-white px-4 py-1.5 rounded text-sm font-semibold transition-colors">
                        Accedi
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="mt-20 px-8 py-12 text-gray-500 dark:text-gray-500 text-sm bg-netflix-black">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-8 gap-y-6 mb-10">
                <div class="space-y-3">
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Audio e
                        Sottotitoli</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Media
                        Center</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Privacy</a>
                    <a href="#"
                        class="block hover:text-gray-400 hover:underline transition-colors">Contattaci</a>
                </div>
                <div class="space-y-3">
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Descrizione
                        audio</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Relazioni
                        con gli investitori</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Note
                        legali</a>
                </div>
                <div class="space-y-3">
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Centro
                        assistenza</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Opportunità
                        di lavoro</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Preferenze
                        per i cookie</a>
                </div>
                <div class="space-y-3">
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Carte
                        regalo</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Condizioni
                        di utilizzo</a>
                    <a href="#" class="block hover:text-gray-400 hover:underline transition-colors">Informazioni
                        sull'azienda</a>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-sm">
                <button
                    class="border border-gray-600 dark:border-gray-600 px-3 py-1.5 hover:text-gray-400 transition-colors">
                    Codice servizio
                </button>
            </div>

            <p class="mt-6 text-xs text-gray-600 dark:text-gray-600">&copy; 2026 Netflix, Inc.</p>
        </div>
    </footer>

    <script>
        // Theme toggle functionality
        const themeToggle = document.getElementById('theme-toggle');
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        // Check for saved theme preference
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') {
            document.body.classList.add('light');
            document.body.classList.remove('dark');
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        } else {
            document.body.classList.add('dark');
            document.body.classList.remove('light');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        }

        themeToggle.addEventListener('click', () => {
            if (document.body.classList.contains('dark')) {
                document.body.classList.remove('dark');
                document.body.classList.add('light');
                localStorage.setItem('theme', 'light');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                document.body.classList.remove('light');
                document.body.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-netflix-black', 'shadow-lg');
                navbar.classList.remove('netflix-nav');
            } else {
                navbar.classList.remove('bg-netflix-black', 'shadow-lg');
                navbar.classList.add('netflix-nav');
            }
        });
    </script>
</body>

</html>
