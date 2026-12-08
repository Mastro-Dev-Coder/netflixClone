<x-layout>
    <!-- Hero Section -->
    <div class="relative h-[50vh] w-full overflow-hidden">
        @if ($featured && $featured->category && $featured->category->name === 'Serie TV')
            <div class="absolute inset-0">
                <img src="{{ $featured->thumbnail }}" class="w-full h-full object-cover" alt="{{ $featured->title }}">
                <div class="absolute inset-0 bg-gradient-to-r from-[#141414] via-[#141414]/60 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-[#141414]/30 via-transparent to-[#141414]"></div>
            </div>
            <div class="absolute bottom-0 left-0 w-full max-w-2xl px-4 md:px-16 pb-24">
                <div class="flex items-center gap-3 mb-3">
                    <span class="bg-blue-600 text-white text-xs font-bold px-2 py-0.5 rounded">SERIE TV</span>
                    @if ($featured->season_count)
                        <span
                            class="bg-white/20 text-white text-xs font-semibold px-2 py-0.5 rounded">{{ $featured->season_count }}
                            Stagioni</span>
                    @endif
                    @if ($featured->video_quality)
                        <span
                            class="bg-green-600/80 text-white text-xs font-semibold px-2 py-0.5 rounded">{{ $featured->video_quality }}</span>
                    @endif
                    @if ($featured->rating)
                        <span class="text-yellow-400 text-xs font-semibold">★ {{ $featured->rating }}%</span>
                    @endif
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4">{{ $featured->title }}</h1>
                <p class="text-sm md:text-base text-gray-300 mb-8 max-w-xl line-clamp-2">{{ $featured->description }}
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('watch', $featured->slug) }}"
                        class="streamit-btn-primary group inline-flex items-center gap-3 px-8 py-3 bg-white text-black font-bold rounded-lg hover:bg-gray-200 transition-all">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                        Riproduci
                    </a>
                    @if ($featured->trailer_url)
                        <button
                            class="streamit-btn-secondary inline-flex items-center gap-3 px-6 py-3 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-lg hover:bg-white/20 transition-all"
                            onclick="openTrailer('{{ $featured->trailer_embed_url ?? '' }}')">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                            </svg>
                            Trailer
                        </button>
                    @endif
                    <button onclick="toggleMovieList({{ $featured->id }}, this)" data-list-btn
                        data-movie-id="{{ $featured->id }}"
                        class="streamit-btn-icon inline-flex items-center justify-center w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full hover:bg-white/20 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                </div>
            </div>
        @else
            <div class="absolute inset-0 bg-gradient-to-r from-[#141414] via-[#141414]/60 to-transparent"></div>
            <div class="absolute bottom-0 left-0 w-full max-w-2xl px-4 md:px-16 pb-24">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4">Serie TV</h1>
                <p class="text-gray-400">Le migliori serie TV di tutti i tempi</p>
            </div>
        @endif
    </div>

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

    <!-- Serie TV Content -->
    <div class="relative -mt-24 z-10 pb-20">
        <div class="space-y-16">
            @forelse($categories as $category)
                @if ($category->movies->count() > 0)
                    <div class="category-row group">
                        <div class="flex items-center justify-between px-4 md:px-16 mb-4">
                            <h2
                                class="text-xl md:text-2xl font-bold text-white hover:text-netflix-red cursor-pointer transition-colors">
                                {{ $category->name }}</h2>
                        </div>
                        <div class="flex space-x-3 overflow-x-auto px-4 md:px-16 py-2">
                            @foreach ($category->movies as $movie)
                                <div
                                    class="movie-card flex-none w-48 md:w-56 lg:w-64 aspect-video relative rounded-md overflow-hidden cursor-pointer group flex-shrink-0">
                                    <img src="{{ $movie->thumbnail }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                        alt="{{ $movie->title }}">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                                        <div class="absolute bottom-0 left-0 right-0 p-4">
                                            <h3 class="font-bold text-sm text-white truncate mb-3">{{ $movie->title }}
                                            </h3>
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('watch', $movie->slug) }}"
                                                    class="bg-white text-black p-2 rounded-full hover:bg-blue-600 hover:text-white transition-colors">
                                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M8 5v14l11-7z" />
                                                    </svg>
                                                </a>
                                                <button onclick="toggleMovieList({{ $movie->id }}, this)"
                                                    data-list-btn data-movie-id="{{ $movie->id }}"
                                                    class="bg-gray-600 text-white p-2 rounded-full hover:bg-white hover:text-black transition-colors">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                                <button
                                                    class="bg-gray-600 text-white p-2 rounded-full hover:bg-red-500 hover:text-white ml-auto transition-colors"
                                                    title="Trailer">
                                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="flex items-center space-x-2 text-xs mt-2">
                                                @if ($movie->season_count)
                                                    <span
                                                        class="text-blue-400 font-semibold">{{ $movie->season_count }}
                                                        stag.</span>
                                                @endif
                                                @if ($movie->rating)
                                                    <span class="text-green-500 font-bold">{{ $movie->rating }}%</span>
                                                @endif
                                                @if ($movie->video_quality)
                                                    <span class="text-gray-400">{{ $movie->video_quality }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @empty
                <div class="text-center py-20">
                    <p class="text-gray-400 text-lg">Nessuna serie TV disponibile al momento.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        // Trailer Modal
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
                })
                .then((response) => response.json())
                .then((data) => {
                    if (!data.success) return;

                    const label = btn.querySelector('[data-list-label]');
                    if (label) {
                        label.textContent = data.action === 'added' ? 'In lista' : '+ Lista';
                    }
                    btn.classList.toggle('is-active', data.action === 'added');
                })
                .catch(() => {});
        }

        function hydrateMovieListButtons() {
            const buttons = document.querySelectorAll('[data-list-btn]');
            buttons.forEach((btn) => {
                const movieId = btn.getAttribute('data-movie-id');
                if (!movieId) return;

                fetch(`/movie-list/check/${movieId}`)
                    .then((response) => response.json())
                    .then((data) => {
                        if (!data.in_list) return;

                        const label = btn.querySelector('[data-list-label]');
                        if (label) label.textContent = 'In lista';
                        btn.classList.add('is-active');
                    })
                    .catch(() => {});
            });
        }

        hydrateMovieListButtons();
    </script>
</x-layout>
