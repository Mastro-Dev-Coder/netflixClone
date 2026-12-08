<x-layout>
    @php
        $modeIcon = match ($mode) {
            'series' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 4v16M17 4v16M4 8h3m10 0h3M4 12h16M4 16h3m10 0h3" />',
            'movies' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16v12H4zM4 10h16M8 6v4m8-4v4" />',
            'trending' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 15l5-5 4 4 7-8" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 6h4v4" />',
            'search' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M10.8 18a7.2 7.2 0 100-14.4 7.2 7.2 0 000 14.4z" />',
            default => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 11.5l9-7 9 7M5 10v9h14v-9" />',
        };
    @endphp

    <section class="relative h-[62vh] min-h-[460px] overflow-hidden">
        @if ($featured)
            <img src="{{ $featured->thumbnail }}" alt="{{ $featured->title }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="movie-hero-overlay absolute inset-0"></div>

            <div class="relative z-10 max-w-[1440px] h-full mx-auto px-4 md:px-8 flex items-end pb-14 fade-rise">
                <div class="max-w-2xl">
                    <span class="inline-block text-xs font-bold tracking-wide rounded-full px-3 py-1 bg-white/15 border border-white/30">{{ $badge }}</span>
                    <h1 class="mt-4 text-4xl md:text-6xl font-black leading-tight">{{ $featured->title }}</h1>
                    <p class="mt-4 text-sm md:text-base text-muted leading-relaxed">{{ $featured->description ?: $pageSubtitle }}</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('watch', $featured->slug) }}" class="btn-primary inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 5v14l11-7-11-7z" />
                            </svg>
                            Riproduci
                        </a>
                        <a href="#catalog-grid" class="btn-soft inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                            Esplora catalogo
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="max-w-[1440px] h-full mx-auto px-4 md:px-8 flex items-end pb-14">
                <div>
                    <span class="inline-block text-xs font-bold tracking-wide rounded-full px-3 py-1 bg-white/15 border border-white/30">{{ $badge }}</span>
                    <h1 class="mt-4 text-4xl md:text-6xl font-black">{{ $pageTitle }}</h1>
                    <p class="mt-4 text-muted">{{ $pageSubtitle }}</p>
                </div>
            </div>
        @endif
    </section>

    <section id="catalog-grid" class="max-w-[1440px] mx-auto px-4 md:px-8 py-10 space-y-10">
        <header class="section-shell p-5 md:p-7">
            <h2 class="inline-flex items-center gap-2 text-2xl md:text-3xl font-bold">
                <svg class="w-6 h-6 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $modeIcon !!}</svg>
                {{ $pageTitle }}
            </h2>
            <p class="text-muted mt-2">{{ $pageSubtitle }}</p>
            @if ($mode === 'search' && $searchTerm)
                <p class="text-xs uppercase tracking-widest text-gray-400 mt-3">query: {{ $searchTerm }}</p>
            @endif
        </header>

        @if (count($movies) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                @foreach ($movies as $movie)
                    <article class="movie-tile bg-black/30 group">
                        <a href="{{ route('watch', $movie->slug) }}" class="block aspect-[2/3] relative">
                            <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <p class="text-sm font-semibold truncate">{{ $movie->title }}</p>
                                <p class="text-xs text-gray-300">{{ $movie->category->name ?? 'Catalogo' }}</p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            @if (method_exists($movies, 'links'))
                <div class="pt-4">{{ $movies->links() }}</div>
            @endif
        @endif

        @foreach ($categories as $category)
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold">{{ $category->name }}</h3>
                </div>

                <div class="overflow-x-auto scrollbar-hide">
                    <div class="flex gap-4 min-w-max pb-1">
                        @foreach ($category->movies as $movie)
                            <article class="movie-tile w-40 md:w-44 lg:w-48 bg-black/30 group">
                                <a href="{{ route('watch', $movie->slug) }}" class="block aspect-[2/3] relative">
                                    <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                                    <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/95 to-transparent">
                                        <p class="text-sm font-semibold truncate">{{ $movie->title }}</p>
                                        <div class="mt-2 flex items-center justify-between text-xs text-gray-300">
                                            <span>{{ $movie->year ?? '----' }}</span>
                                            <button type="button" onclick="toggleMovieList({{ $movie->id }}, this)" data-list-btn data-movie-id="{{ $movie->id }}" class="list-toggle-btn inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 12h12M12 6v12" />
                                                </svg>
                                                <span data-list-label>+ Lista</span>
                                            </button>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach

        @if ($categories->isEmpty() && count($movies) === 0)
            <div class="section-shell p-10 text-center">
                <h3 class="text-2xl font-bold">Catalogo in aggiornamento</h3>
                <p class="text-muted mt-3">Non abbiamo trovato contenuti per questa sezione.</p>
                <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2 mt-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 11.5l9-7 9 7M5 10v9h14v-9" />
                    </svg>
                    Torna alla home
                </a>
            </div>
        @endif
    </section>

    <script>
        function toggleMovieList(movieId, btn) {
            fetch('{{ route('movie-list.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    movie_id: movieId,
                    type: 'my_list'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    return;
                }

                const isActive = data.action === 'added';
                const label = btn.querySelector('[data-list-label]');
                if (label) {
                    label.textContent = isActive ? 'In lista' : '+ Lista';
                }
                btn.classList.toggle('is-active', isActive);
            })
            .catch(() => {});
        }

        function hydrateMovieListButtons() {
            const buttons = document.querySelectorAll('[data-list-btn]');
            buttons.forEach((btn) => {
                const movieId = btn.getAttribute('data-movie-id');
                if (!movieId) {
                    return;
                }

                fetch(`/movie-list/check/${movieId}`)
                    .then((response) => response.json())
                    .then((data) => {
                        if (!data.in_list) {
                            return;
                        }

                        const label = btn.querySelector('[data-list-label]');
                        if (label) {
                            label.textContent = 'In lista';
                        }
                        btn.classList.add('is-active');
                    })
                    .catch(() => {});
            });
        }

        hydrateMovieListButtons();
    </script>
</x-layout>
