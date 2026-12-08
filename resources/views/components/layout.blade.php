<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ App\Models\Setting::getValue('site_name', 'Netflix Clone') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . App\Models\Setting::getValue('favicon_url')) }}"
        type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-color: {{ App\Models\Setting::getValue('primary_color', '#E50914') }};
            --secondary-color: {{ App\Models\Setting::getValue('secondary_color', '#141414') }};
        }

        .brand-text {
            color: var(--primary-color);
        }
    </style>
</head>

<body class="antialiased dark">
    @php
        $navItems = [
            [
                'route' => 'home',
                'label' => 'Home',
                'icon' => '<path fill="currentColor" d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>',
            ],
            [
                'route' => 'series',
                'label' => 'Serie',
                'icon' => '<path fill="currentColor" d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2h8v-2h5c1.1 0 1.99-.9 1.99-2L23 5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z"/>',
            ],
            [
                'route' => 'movies',
                'label' => 'Film',
                'icon' => '<path fill="currentColor" d="M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z"/>',
            ],
            [
                'route' => 'trending',
                'label' => 'Trending',
                'icon' => '<path fill="currentColor" d="M17.71 11.29l-9-9c-.39-.39-1.02-.39-1.41 0l-9 9c-.39.39-.39 1.02 0 1.41l9 9c.39.39 1.02.39 1.41 0l9-9c.39-.38.39-1.01 0-1.41zM14 14.5V12h-4v3H8v-4c0-.55.45-1 1-1h5V7.5l3.5 3.5-3.5 3.5z"/>',
            ],
            [
                'route' => 'mylist',
                'label' => 'La mia lista',
                'icon' => '<path fill="currentColor" d="M14 10H2v2h12v-2zm0-4H2v2h12V6zm4 8v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM2 16h8v-2H2v2z"/>',
            ],
            [
                'route' => 'subscriptions',
                'label' => 'Abbonamenti',
                'icon' => '<path fill="currentColor" d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>',
            ],
        ];
    @endphp

    <nav id="site-navbar" class="glass-nav fixed top-0 inset-x-0 z-50 transition-all duration-300">
        <div class="max-w-[1440px] mx-auto px-4 md:px-8 py-3">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="brand-text text-2xl md:text-3xl font-black tracking-tight">
                        {{ App\Models\Setting::getValue('site_name') }}
                    </a>

                    <div class="hidden xl:flex items-center gap-5 text-sm">
                        @foreach ($navItems as $item)
                            <a href="{{ route($item['route']) }}"
                                class="inline-flex items-center gap-1.5 {{ request()->routeIs($item['route']) ? 'text-white font-semibold' : 'text-gray-300 hover:text-white' }} transition-colors">
                                <svg class="w-4 h-4" fill="currentColor"
                                    viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="hidden lg:flex items-center gap-3">
                    <form action="{{ route('search') }}" method="GET" class="relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cerca film, serie, cast..."
                            class="focus-ring w-72 rounded-xl border border-white/20 bg-black/35 text-sm text-white placeholder:text-gray-400 px-10 py-2.5">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-5.2-5.2M10.8 18a7.2 7.2 0 100-14.4 7.2 7.2 0 000 14.4z" />
                        </svg>
                    </form>

                    <button id="theme-toggle" type="button"
                        class="focus-ring rounded-xl border border-white/20 bg-white/10 p-2 text-white">
                        <svg id="sun-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v2m0 14v2m9-9h-2M5 12H3m14.4 6.4l-1.4-1.4M7 7L5.6 5.6m11.8 0L16 7M7 17l-1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                        <svg id="moon-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.35 15.35A9 9 0 018.65 3.65 9 9 0 1012 21a9 9 0 008.35-5.65z" />
                        </svg>
                    </button>

                    @auth
                        <div class="relative">
                            <button type="button" data-profile-menu-toggle
                                class="profile-trigger focus-ring rounded-xl border border-white/20 px-3 py-2 text-sm text-white">
                                {{ Auth::user()->name }}
                            </button>
                            <div data-profile-menu
                                class="profile-menu absolute right-0 mt-2 w-56 rounded-xl border border-white/10 p-2 hidden">
                                @if (Auth::user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="profile-item block rounded-lg px-3 py-2 text-sm text-gray-300 hover:text-white">Pannello
                                        admin</a>
                                @endif
                                <a href="{{ route('profile.edit') }}"
                                    class="profile-item block rounded-lg px-3 py-2 text-sm text-gray-300 hover:text-white">Profilo</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        class="profile-item w-full text-left rounded-lg px-3 py-2 text-sm text-gray-300 hover:text-white">Esci</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>

                <button id="mobile-menu-toggle" type="button"
                    class="lg:hidden focus-ring rounded-xl border border-white/20 bg-white/10 p-2 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>

            <div id="mobile-menu"
                class="hidden lg:hidden mt-3 rounded-xl border border-white/15 bg-[#0f1118] p-3 space-y-2">
                <form action="{{ route('search') }}" method="GET" class="mb-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cerca nel catalogo"
                        class="focus-ring w-full rounded-lg border border-white/20 bg-black/30 text-sm text-white px-3 py-2">
                </form>
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request()->routeIs($item['route']) ? 'bg-white/10 text-white' : 'text-gray-300' }}">
                        <svg class="w-4 h-4" fill="currentColor"
                            viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @auth
                    @if (Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}"
                            class="block rounded-lg px-3 py-2 text-sm text-gray-300">Admin</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <footer class="bg-[#0f1118] border-t border-white/10 mt-16">
        <div class="max-w-[1440px] mx-auto px-4 md:px-8 py-12">
            @php
                $footerPages = App\Models\Page::query()
                    ->where('is_published', true)
                    ->where('show_in_footer', true)
                    ->orderBy('sort_order')
                    ->get();
            @endphp

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
                <!-- Brand & Social -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <a href="{{ route('home') }}" class="brand-text text-2xl font-black tracking-tight">
                        {{ App\Models\Setting::getValue('site_name', 'NETFLIX') }}
                    </a>
                    <p class="mt-4 text-sm text-gray-400">
                        La tua piattaforma di streaming preferita. Film e serie TV sempre aggiornati.
                    </p>
                    <div class="flex items-center gap-4 mt-6">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-netflix-red transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-netflix-red transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-netflix-red transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-netflix-red transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Link Rapidi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-netflix-red transition-colors">Home</a>
                        </li>
                        <li><a href="{{ route('movies') }}" class="hover:text-netflix-red transition-colors">Film</a>
                        </li>
                        <li><a href="{{ route('series') }}" class="hover:text-netflix-red transition-colors">Serie
                                TV</a></li>
                        <li><a href="{{ route('trending') }}"
                                class="hover:text-netflix-red transition-colors">Trending</a></li>
                        <li><a href="{{ route('mylist') }}" class="hover:text-netflix-red transition-colors">La mia
                                lista</a></li>
                    </ul>
                </div>

                <!-- Info Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Informazioni</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        @forelse ($footerPages as $page)
                            <li><a href="{{ url('/' . $page->slug) }}"
                                    class="hover:text-netflix-red transition-colors">{{ $page->title }}</a></li>
                        @empty
                            <li><a href="#" class="hover:text-netflix-red transition-colors">Centro
                                    assistenza</a></li>
                            <li><a href="#" class="hover:text-netflix-red transition-colors">Termini di
                                    servizio</a></li>
                            <li><a href="#" class="hover:text-netflix-red transition-colors">Privacy</a></li>
                            <li><a href="#" class="hover:text-netflix-red transition-colors">Cookie</a></li>
                        @endforelse
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Contatti</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-netflix-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            info@streaming.com
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-netflix-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Italia
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }}
                    {{ App\Models\Setting::getValue('site_name', 'Netflix Clone') }}. Tutti i diritti riservati.</p>
                <div class="flex items-center gap-6 text-xs text-gray-500">
                    <a href="#" class="hover:text-gray-400">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-400">Termini di Servizio</a>
                    <a href="#" class="hover:text-gray-400">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
