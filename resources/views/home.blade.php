<x-layout>
    <!-- Featured Video Player - Hero Carousel -->
    <section class="relative h-[85vh] min-h-[600px] overflow-hidden" id="hero-carousel">
        @php
            $featuredHero = $featuredMovies->first() ?? $fallbackFeatured;
        @endphp

        @if ($featuredMovies->count() > 1)
            <!-- Carousel Slides -->
            @foreach ($featuredMovies as $index => $movie)
                <div class="hero-slide absolute inset-0 transition-opacity duration-700 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                    data-hero-slide="{{ $index }}">
                    <!-- Background -->
                    <div class="absolute inset-0">
                        <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f0f0f] via-[#0f0f0f]/60 to-transparent">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-r from-[#0f0f0f]/80 via-transparent to-transparent">
                        </div>
                    </div>

                    <!-- Featured Content -->
                    <div class="relative z-10 max-w-[1440px] mx-auto px-4 md:px-8 h-full flex items-end pb-20">
                        <div class="max-w-3xl fade-rise">
                            <!-- Badges -->
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                                @if ($movie->is_series)
                                    <span class="streamit-badge bg-blue-600 text-white">SERIE TV</span>
                                @else
                                    <span class="streamit-badge bg-netflix-red text-white">FILM</span>
                                @endif
                                @if ($movie->video_quality)
                                    <span
                                        class="streamit-badge bg-green-600 text-white">{{ $movie->video_quality }}</span>
                                @endif
                                @if ($movie->rating)
                                    <span
                                        class="streamit-badge bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">{{ $movie->rating }}%
                                        Match</span>
                                @endif
                                @if ($movie->year)
                                    <span class="text-gray-300">{{ $movie->year }}</span>
                                @endif
                            </div>

                            <!-- Title -->
                            <h1
                                class="text-4xl md:text-6xl lg:text-7xl font-black leading-tight text-white drop-shadow-lg mb-4">
                                {{ $movie->title }}
                            </h1>

                            <!-- Description -->
                            <p class="text-base md:text-lg text-gray-200 line-clamp-3 max-w-xl mb-6">
                                {{ $movie->description ?: 'Scopri i migliori titoli del nostro catalogo.' }}
                            </p>

                            <!-- Action Buttons -->
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('watch', $movie->slug) }}"
                                    class="streamit-btn-primary group inline-flex items-center gap-3 px-8 py-3 bg-white text-black font-bold rounded-lg hover:bg-gray-200 transition-all">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                    Riproduci
                                </a>
                                @if ($movie->trailer_url)
                                    <button onclick="openTrailer('{{ $movie->trailer_embed_url ?? '' }}')"
                                        class="streamit-btn-secondary inline-flex items-center gap-3 px-6 py-3 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-lg hover:bg-white/20 transition-all">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                                        </svg>
                                        Trailer
                                    </button>
                                @endif
                                <button onclick="toggleMovieList({{ $movie->id }}, this)" data-list-btn
                                    data-movie-id="{{ $movie->id }}"
                                    class="streamit-btn-icon inline-flex items-center justify-center w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full hover:bg-white/20 transition-all">
                                    <svg class="w-5 h-5 list-icon" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    <svg class="w-5 h-5 list-icon-added hidden text-green-400" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Hero Carousel Left Arrow -->
            <button
                class="hero-nav-arrow hero-nav-prev absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-30 w-14 h-14 md:w-16 md:h-16 bg-black/60 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-netflix-red hover:scale-110 transition-all duration-300 group"
                id="hero-prev">
                <svg class="w-6 h-6 md:w-8 md:h-8 text-white group-hover:scale-110 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Hero Carousel Right Arrow -->
            <button
                class="hero-nav-arrow hero-nav-next absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-30 w-14 h-14 md:w-16 md:h-16 bg-black/60 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-netflix-red hover:scale-110 transition-all duration-300 group"
                id="hero-next">
                <svg class="w-6 h-6 md:w-8 md:h-8 text-white group-hover:scale-110 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Hero Carousel Dots (bottom center) -->
            <div class="absolute z-30 bottom-8 left-1/2 -translate-x-1/2 flex items-center gap-3" id="hero-dots">
                @foreach ($featuredMovies as $index => $movie)
                    <button
                        class="hero-dot w-3 h-3 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 {{ $index === 0 ? 'bg-netflix-red scale-125' : '' }}"
                        data-hero-dot="{{ $index }}"></button>
                @endforeach
            </div>
        @elseif ($featuredHero)
            <!-- Single Featured Hero (no carousel) -->
            <div class="absolute inset-0">
                <img src="{{ $featuredHero->thumbnail }}" alt="{{ $featuredHero->title }}"
                    class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f0f0f] via-[#0f0f0f]/60 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-[#0f0f0f]/80 via-transparent to-transparent"></div>
            </div>

            <!-- Featured Content -->
            <div class="relative z-10 max-w-[1440px] mx-auto px-4 md:px-8 h-full flex items-end pb-20">
                <div class="max-w-3xl fade-rise">
                    <!-- Badges -->
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        @if ($featuredHero->is_series)
                            <span class="streamit-badge bg-blue-600 text-white">SERIE TV</span>
                        @else
                            <span class="streamit-badge bg-netflix-red text-white">FILM</span>
                        @endif
                        @if ($featuredHero->video_quality)
                            <span
                                class="streamit-badge bg-green-600 text-white">{{ $featuredHero->video_quality }}</span>
                        @endif
                        @if ($featuredHero->rating)
                            <span
                                class="streamit-badge bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">{{ $featuredHero->rating }}%
                                Match</span>
                        @endif
                        @if ($featuredHero->year)
                            <span class="text-gray-300">{{ $featuredHero->year }}</span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1
                        class="text-4xl md:text-6xl lg:text-7xl font-black leading-tight text-white drop-shadow-lg mb-4">
                        {{ $featuredHero->title }}
                    </h1>

                    <!-- Description -->
                    <p class="text-base md:text-lg text-gray-200 line-clamp-3 max-w-xl mb-6">
                        {{ $featuredHero->description ?: 'Scopri i migliori titoli del nostro catalogo.' }}
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('watch', $featuredHero->slug) }}"
                            class="streamit-btn-primary group inline-flex items-center gap-3 px-8 py-3 bg-white text-black font-bold rounded-lg hover:bg-gray-200 transition-all">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                            Riproduci
                        </a>
                        @if ($featuredHero->trailer_url)
                            <button onclick="openTrailer('{{ $featuredHero->trailer_embed_url ?? '' }}')"
                                class="streamit-btn-secondary inline-flex items-center gap-3 px-6 py-3 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-lg hover:bg-white/20 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                                </svg>
                                Trailer
                            </button>
                        @endif
                        <button onclick="toggleMovieList({{ $featuredHero->id }}, this)" data-list-btn
                            data-movie-id="{{ $featuredHero->id }}"
                            class="streamit-btn-icon inline-flex items-center justify-center w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full hover:bg-white/20 transition-all">
                            <svg class="w-5 h-5 list-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <svg class="w-5 h-5 list-icon-added hidden text-green-400" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-[#0f0f0f] to-black"></div>
            <div class="relative z-10 max-w-[1440px] mx-auto px-4 md:px-8 h-full flex items-center pb-20">
                <div>
                    <h1 class="text-4xl md:text-6xl font-black">Benvenuto</h1>
                    <p class="mt-3 text-gray-400">Importa contenuti dal pannello admin.</p>
                </div>
            </div>
        @endif

    </section>

    <!-- Trailer Modal -->
    <div class="trailer-modal fixed inset-0 z-50 hidden" id="trailer-modal">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-sm" id="trailer-backdrop"></div>
        <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
            <div class="w-full max-w-5xl">
                <div class="relative aspect-video bg-black rounded-xl overflow-hidden shadow-2xl">
                    <iframe id="trailer-iframe" class="w-full h-full" src="" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <button class="absolute -top-12 right-0 text-white hover:text-netflix-red transition-colors"
                        id="close-trailer">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Movie Categories - Streamit Style -->
    <section class="max-w-[1440px] mx-auto px-4 md:px-8 py-10 space-y-12">

        @forelse ($categories as $category)
            @if ($category->movies->isNotEmpty())
                <section class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl md:text-2xl font-bold">{{ $category->name }}</h3>
                        <a href="{{ route('search', ['q' => $category->name]) }}"
                            class="text-sm text-gray-300 hover:text-white">Esplora</a>
                    </div>

                    <!-- Carousel with Arrows -->
                    <div class="relative group">
                        <!-- Left Arrow -->
                        <button
                            class="carousel-arrow left-0 left-arrow opacity-0 group-hover:opacity-100 transition-opacity duration-300 absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 z-20 w-10 h-10 md:w-12 md:h-12 bg-black/70 rounded-full flex items-center justify-center hover:bg-netflix-red transition-colors">
                            <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <!-- Right Arrow -->
                        <button
                            class="carousel-arrow right-0 right-arrow opacity-0 group-hover:opacity-100 transition-opacity duration-300 absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 z-20 w-10 h-10 md:w-12 md:h-12 bg-black/70 rounded-full flex items-center justify-center hover:bg-netflix-red transition-colors">
                            <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Movies Container -->
                        <div class="carousel-container overflow-x-auto scrollbar-hide" data-carousel>
                            <div class="flex gap-4 min-w-max pb-1 carousel-track">
                                @foreach ($category->movies as $movie)
                                    <article class="streamit-movie-card w-40 md:w-44 lg:w-48 flex-shrink-0 group">
                                        <a href="{{ route('watch', $movie->slug) }}"
                                            class="block aspect-[2/3] relative rounded-xl overflow-hidden">
                                            <!-- Thumbnail -->
                                            <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

                                            <!-- Overlay on hover -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                                                <!-- Play Button -->
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                    <div
                                                        class="w-14 h-14 rounded-full bg-netflix-red flex items-center justify-center transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                                        <svg class="w-6 h-6 text-white ml-1" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z" />
                                                        </svg>
                                                    </div>
                                                </div>

                                                <!-- Info at bottom -->
                                                <div class="absolute bottom-0 left-0 right-0 p-3">
                                                    <h4 class="text-white font-semibold text-sm truncate mb-2">
                                                        {{ $movie->title }}</h4>
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center gap-1 text-xs text-gray-300">
                                                            @if ($movie->year)
                                                                <span>{{ $movie->year }}</span>
                                                            @endif
                                                            @if ($movie->duration)
                                                                <span
                                                                    class="text-gray-500">•</span><span>{{ $movie->duration }}
                                                                    min</span>
                                                            @endif
                                                        </div>
                                                        <button type="button"
                                                            onclick="toggleMovieList({{ $movie->id }}, this)"
                                                            data-list-btn data-movie-id="{{ $movie->id }}"
                                                            class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center hover:bg-netflix-red transition-colors">
                                                            <svg class="w-4 h-4 list-icon" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                            <svg class="w-4 h-4 list-icon-added hidden"
                                                                fill="currentColor" viewBox="0 0 24 24">
                                                                <path
                                                                    d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Badges -->
                                            <div class="absolute top-2 left-2 flex flex-col gap-1">
                                                @if ($movie->is_series)
                                                    <span
                                                        class="streamit-badge bg-blue-600 text-white text-[10px]">Serie</span>
                                                @endif
                                                @if ($movie->video_quality)
                                                    <span
                                                        class="streamit-badge bg-green-600 text-white text-[10px]">{{ $movie->video_quality }}</span>
                                                @endif
                                            </div>

                                            <!-- Rating -->
                                            @if ($movie->rating)
                                                <div class="absolute top-2 right-2">
                                                    <span
                                                        class="streamit-badge bg-black/70 text-green-400 text-[10px]">{{ $movie->rating }}%</span>
                                                </div>
                                            @endif
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                </section>
            @endif
        @empty
            <div class="section-shell p-10 text-center">
                <h3 class="text-2xl font-bold">Nessun contenuto disponibile</h3>
                <p class="text-muted mt-3">Aggiungi film e serie dal pannello admin per popolare il catalogo.</p>
            </div>
        @endforelse
    </section>

    <script>
        // Trailer Modal Functions
        const trailerModal = document.getElementById('trailer-modal');
        const trailerIframe = document.getElementById('trailer-iframe');
        const closeTrailer = document.getElementById('close-trailer');
        const trailerBackdrop = document.getElementById('trailer-backdrop');

        function openTrailer(url) {
            if (url && trailerModal && trailerIframe) {
                trailerIframe.src = url + '?autoplay=1';
                trailerModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeTrailerModal() {
            if (trailerIframe) trailerIframe.src = '';
            if (trailerModal) trailerModal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (closeTrailer) closeTrailer.addEventListener('click', closeTrailerModal);
        if (trailerBackdrop) trailerBackdrop.addEventListener('click', closeTrailerModal);
        if (trailerModal) {
            trailerModal.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeTrailerModal();
            });
        }

        // Hero Carousel with Auto-scroll
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroDots = document.querySelectorAll('.hero-dot');
        const heroPrev = document.getElementById('hero-prev');
        const heroNext = document.getElementById('hero-next');
        let currentHero = 0;
        let heroInterval = null;

        function setHero(index) {
            if (heroSlides.length === 0) return;

            heroSlides.forEach((slide, i) => {
                slide.classList.toggle('opacity-100', i === index);
                slide.classList.toggle('opacity-0', i !== index);
            });

            heroDots.forEach((dot, i) => {
                dot.classList.toggle('bg-netflix-red', i === index);
                dot.classList.toggle('scale-125', i === index);
                dot.classList.toggle('bg-white', i !== index);
                dot.classList.toggle('bg-white/40', i !== index);
                dot.classList.toggle('hover:bg-white/60', i !== index);
            });

            currentHero = index;
        }

        function nextHero() {
            if (heroSlides.length > 1) {
                setHero((currentHero + 1) % heroSlides.length);
            }
        }

        function prevHero() {
            if (heroSlides.length > 1) {
                setHero((currentHero - 1 + heroSlides.length) % heroSlides.length);
            }
        }

        // Auto-scroll every 6 seconds
        function startHeroAutoScroll() {
            if (heroSlides.length > 1) {
                heroInterval = setInterval(nextHero, 6000);
            }
        }

        function stopHeroAutoScroll() {
            if (heroInterval) {
                clearInterval(heroInterval);
                heroInterval = null;
            }
        }

        // Event listeners for dots
        heroDots.forEach((dot, idx) => dot.addEventListener('click', () => {
            setHero(idx);
            stopHeroAutoScroll();
            startHeroAutoScroll();
        }));

        // Event listeners for arrows
        if (heroPrev) {
            heroPrev.addEventListener('click', () => {
                prevHero();
                stopHeroAutoScroll();
                startHeroAutoScroll();
            });
        }

        if (heroNext) {
            heroNext.addEventListener('click', () => {
                nextHero();
                stopHeroAutoScroll();
                startHeroAutoScroll();
            });
        }

        // Start auto-scroll
        startHeroAutoScroll();

        // Pause on hover
        const heroCarousel = document.getElementById('hero-carousel');
        if (heroCarousel) {
            heroCarousel.addEventListener('mouseenter', stopHeroAutoScroll);
            heroCarousel.addEventListener('mouseleave', startHeroAutoScroll);
        }

        // Movie List Toggle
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
                }).then((response) => response.json())
                .then((data) => {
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

        // Carousel Navigation
        document.querySelectorAll('.carousel-arrow').forEach(arrow => {
            arrow.addEventListener('click', function(e) {
                e.preventDefault();
                const container = this.closest('.relative.group').querySelector('.carousel-container');
                const scrollAmount = container.clientWidth * 0.8;

                if (this.classList.contains('left-arrow')) {
                    container.scrollBy({
                        left: -scrollAmount,
                        behavior: 'smooth'
                    });
                } else {
                    container.scrollBy({
                        left: scrollAmount,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</x-layout>
