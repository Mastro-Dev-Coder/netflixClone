<!DOCTYPE html>
<html lang="it" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | {{ App\Models\Setting::getValue('site_name', 'Netflix Clone') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . App\Models\Setting::getValue('favicon_url')) }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-color: {{ App\Models\Setting::getValue('primary_color', '#E50914') }};
        }

        .admin-active {
            background: linear-gradient(
                120deg,
                color-mix(in srgb, var(--primary-color) 25%, transparent),
                color-mix(in srgb, var(--primary-color) 8%, transparent)
            );
            border-color: color-mix(in srgb, var(--primary-color) 40%, transparent);
            color: #fff;
        }

        .admin-brand {
            color: var(--primary-color);
        }
    </style>
</head>

<body class="dark antialiased">
    @php
        $menuGroups = [
            [
                'id' => 'contenuti',
                'label' => 'Contenuti',
                'icon' => '<path fill="currentColor" d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-8 12.5v-9l6 4.5-6 4.5z"/>',
                'items' => [
                    ['route' => 'admin.movies.index', 'match' => 'admin.movies.*', 'label' => 'Film', 'icon' => '<path fill="currentColor" d="M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z"/>'],
                    ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Categorie', 'icon' => '<path fill="currentColor" d="M12 2l-5.5 9h11L12 2zm0 3.84L13.93 9h-3.87L12 5.84zM17.5 13c-2.49 0-4.5 2.01-4.5 4.5s2.01 4.5 4.5 4.5 4.5-2.01 4.5-4.5-2.01-4.5-4.5-4.5zm0 7c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5zM3 21.5h8v-8H3v8zm2-6h4v4H5v-4z"/>'],
                    ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'label' => 'Pagine', 'icon' => '<path fill="currentColor" d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>'],
                    ['route' => 'admin.ads.index', 'match' => 'admin.ads.*', 'label' => 'Ads', 'icon' => '<path fill="currentColor" d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm3-6c0-1.66-1.34-3-3-3s-3 1.34-3 3 1.34 3 3 3 3-1.34 3-3z"/>'],
                ],
            ],
            [
                'id' => 'business',
                'label' => 'Business',
                'icon' => '<path fill="currentColor" d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>',
                'items' => [
                    ['route' => 'admin.subscriptions.index', 'match' => 'admin.subscriptions.*', 'label' => 'Abbonamenti', 'icon' => '<path fill="currentColor" d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>'],
                    ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Utenti', 'icon' => '<path fill="currentColor" d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>'],
                ],
            ],
            [
                'id' => 'sistema',
                'label' => 'Sistema',
                'icon' => '<path fill="currentColor" d="M19.14 12.94c.04-.31.06-.63.06-.94 0-.31-.02-.63-.06-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>',
                'items' => [
                    ['route' => 'admin.settings.index', 'match' => 'admin.settings.index', 'label' => 'Impostazioni', 'icon' => '<path fill="currentColor" d="M19.14 12.94c.04-.31.06-.63.06-.94 0-.31-.02-.63-.06-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>'],
                    ['route' => 'admin.settings.email', 'match' => 'admin.settings.email', 'label' => 'Email', 'icon' => '<path fill="currentColor" d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>'],
                    ['route' => 'admin.settings.seo', 'match' => 'admin.settings.seo', 'label' => 'SEO', 'icon' => '<path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>'],
                    ['route' => 'admin.settings.social', 'match' => 'admin.settings.social', 'label' => 'Social', 'icon' => '<path fill="currentColor" d="M22.46 6c-.85.38-1.78.64-2.75.76 1-.6 1.76-1.55 2.12-2.68-.93.55-1.96.95-3.06 1.17-.88-.94-2.13-1.53-3.51-1.53-2.66 0-4.81 2.16-4.81 4.81 0 .38.04.75.13 1.1-4-.2-7.58-2.11-9.96-5.02-.42.72-.66 1.56-.66 2.46 0 1.68.85 3.16 2.14 4.02-.79-.02-1.53-.24-2.18-.6v.06c0 2.35 1.67 4.31 3.88 4.76-.4.1-.83.16-1.27.16-.31 0-.62-.03-.92-.08.63 1.96 2.45 3.39 4.61 3.43-1.69 1.32-3.83 2.1-6.15 2.1-.4 0-.8-.02-1.19-.07 2.19 1.4 4.78 2.22 7.57 2.22 9.07 0 14.02-7.52 14.02-14.02 0-.21 0-.43-.01-.64.96-.69 1.79-1.56 2.45-2.55z"/>'],
                    ['route' => 'admin.settings.design', 'match' => 'admin.settings.design', 'label' => 'Design', 'icon' => '<path fill="currentColor" d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 9 6.5 9 8 9.67 8 10.5 7.33 12 6.5 12zm3-4C8.67 8 8 7.33 8 6.5S8.67 5 9.5 5s1.5.67 1.5 1.5S10.33 8 9.5 8zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 5 14.5 5s1.5.67 1.5 1.5S15.33 8 14.5 8zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 9 17.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>'],
                    ['route' => 'admin.import.index', 'match' => 'admin.import.*', 'label' => 'Import', 'icon' => '<path fill="currentColor" d="M9 16h6v-6h4l-7-7-7 7h4v6zm-4 2h14v2H5v-2z"/>'],
                ],
            ],
        ];
    @endphp

    <div class="min-h-screen flex bg-[#090b11]">
        <div id="admin-overlay" class="hidden fixed inset-0 bg-black/60 z-40 lg:hidden"></div>

        <aside id="admin-sidebar" class="fixed lg:static inset-y-0 left-0 w-72 max-w-[86vw] z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 border-r border-white/10 bg-[#0f121b]">
            <div class="h-full flex flex-col">
                <div class="px-5 py-5 border-b border-white/10 flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="admin-brand text-2xl font-black tracking-tight">{{ App\Models\Setting::getValue('site_name', 'Studio') }}</a>
                    <button type="button" id="admin-close" class="lg:hidden text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="p-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl border px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.dashboard') ? 'admin-active' : 'border-white/10 text-gray-300 hover:bg-white/5' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    @foreach ($menuGroups as $group)
                        @php
                            $groupActive = false;
                            foreach ($group['items'] as $it) {
                                if (request()->routeIs($it['match']) || request()->routeIs($it['route'])) {
                                    $groupActive = true;
                                    break;
                                }
                            }
                        @endphp

                        <section class="rounded-xl border border-white/10" data-menu-group="{{ $group['id'] }}" data-default-open="{{ $groupActive ? '1' : '0' }}">
                            <button type="button" class="w-full flex items-center justify-between px-4 py-2.5 text-sm text-gray-200 hover:bg-white/5 rounded-xl" data-menu-toggle>
                                <span class="flex items-center gap-3">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $group['icon'] !!}</svg>
                                    {{ $group['label'] }}
                                </span>
                                <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-menu-arrow>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div class="px-2 pb-2 space-y-1 hidden" data-menu-panel>
                                @foreach ($group['items'] as $item)
                                    <a href="{{ route($item['route']) }}" class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm transition {{ request()->routeIs($item['match']) || request()->routeIs($item['route']) ? 'admin-active' : 'border-transparent text-gray-300 hover:bg-white/5' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </nav>

                <div class="mt-auto p-4 border-t border-white/10 space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2 text-sm text-gray-300 hover:bg-white/5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4m-4-8h6m0 0v6m0-6L10 16" />
                        </svg>
                        Vai al sito
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-2 text-sm text-red-300 hover:bg-red-500/20">Esci</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-40 border-b border-white/10 bg-[#0d1018]/95 backdrop-blur">
                <div class="px-4 md:px-8 py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <button type="button" id="admin-open" class="lg:hidden rounded-lg border border-white/15 px-2.5 py-1.5 text-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h1 class="text-sm md:text-base text-gray-300">Admin Console</h1>
                    </div>
                    <div class="text-xs text-gray-400">{{ now()->format('d/m/Y H:i') }}</div>
                </div>
            </header>

            <main class="px-4 md:px-8 py-6 md:py-8">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-green-500/30 bg-green-500/10 p-3 text-green-200 text-sm">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-3 text-red-200 text-sm">{{ session('error') }}</div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        const adminSidebar = document.getElementById('admin-sidebar');
        const adminOpen = document.getElementById('admin-open');
        const adminClose = document.getElementById('admin-close');
        const adminOverlay = document.getElementById('admin-overlay');

        function openSidebar() {
            adminSidebar.classList.remove('-translate-x-full');
            adminOverlay.classList.remove('hidden');
        }

        function closeSidebar() {
            adminSidebar.classList.add('-translate-x-full');
            adminOverlay.classList.add('hidden');
        }

        if (adminOpen && adminSidebar) {
            adminOpen.addEventListener('click', openSidebar);
        }

        if (adminClose && adminSidebar) {
            adminClose.addEventListener('click', closeSidebar);
        }

        if (adminOverlay) {
            adminOverlay.addEventListener('click', closeSidebar);
        }

        const groupState = JSON.parse(localStorage.getItem('admin_menu_groups') || '{}');
        document.querySelectorAll('[data-menu-group]').forEach((groupEl) => {
            const key = groupEl.getAttribute('data-menu-group');
            const panel = groupEl.querySelector('[data-menu-panel]');
            const button = groupEl.querySelector('[data-menu-toggle]');
            const arrow = groupEl.querySelector('[data-menu-arrow]');
            const defaultOpen = groupEl.getAttribute('data-default-open') === '1';
            const isOpen = Object.prototype.hasOwnProperty.call(groupState, key) ? groupState[key] : defaultOpen;

            const applyState = (open) => {
                panel.classList.toggle('hidden', !open);
                arrow.classList.toggle('rotate-90', open);
                groupState[key] = open;
                localStorage.setItem('admin_menu_groups', JSON.stringify(groupState));
            };

            applyState(isOpen);
            button.addEventListener('click', () => applyState(panel.classList.contains('hidden')));
        });
    </script>
</body>

</html>
