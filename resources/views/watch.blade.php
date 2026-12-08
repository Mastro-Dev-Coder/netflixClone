<x-layout>
    <!-- Video Player Section - Fullscreen Immersive -->
    <section class="relative w-full">
        <div class="relative w-full bg-black">
            <!-- Video Player - VIDSR Embed -->
            <div class="netflix-player relative bg-black w-full" id="netflix-player">
                @php
                    $vidsrcUrl = '';
                    // Try multiple VIDSR sources
                    if (!empty($movie->imdb_id)) {
                        // Try vidsrc.in first (more reliable)
                        $vidsrcUrl = 'https://vidsrc.in/embed/movie/' . $movie->imdb_id;
                    } elseif (!empty($movie->video_url) && strpos($movie->video_url, 'http') === 0) {
                        // Fallback to direct video URL
                        $vidsrcUrl = $movie->video_url;
                    }
                @endphp
                @if ($vidsrcUrl)
                    <iframe id="vidsrc-iframe" src="{{ $vidsrcUrl }}"
                        class="w-full h-[56.25vw] max-h-[85vh] object-contain" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        allowfullscreen loading="lazy">
                    </iframe>
                @else
                    <div class="aspect-video bg-black flex items-center justify-center h-[56.25vw] max-h-[85vh]">
                        <div class="text-center p-10">
                            <p class="text-xl font-semibold text-white">Video non disponibile</p>
                            <p class="text-gray-400 mt-2">Per questo titolo non è ancora stato caricato uno stream.</p>
                            <p class="text-gray-500 text-sm mt-4">Assicurati che il film abbia un IMDB ID configurato.
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Player Controls Overlay (hidden for VIDSR) -->
            @if (false && $movie->video_url)
                <div class="player-overlay absolute inset-0 transition-opacity duration-300" id="player-overlay"
                    style="opacity: 1;">
                    <!-- Top Gradient -->
                    <div
                        class="absolute inset-x-0 top-0 h-20 md:h-24 bg-gradient-to-b from-black/90 via-black/50 to-transparent">
                    </div>

                    <!-- Movie Info in Header -->
                    <div class="absolute inset-x-0 top-16 md:top-20 px-4 md:px-8">
                        <nav class="flex items-center gap-2 text-sm text-gray-300 mb-2">
                            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                            <span>/</span>
                            <a href="{{ $movie->is_series ? route('series') : route('movies') }}"
                                class="hover:text-white">{{ $movie->is_series ? 'Serie TV' : 'Film' }}</a>
                            <span>/</span>
                            <span class="text-white truncate">{{ $movie->title }}</span>
                        </nav>
                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-black text-white drop-shadow-lg">
                            {{ $movie->title }}</h1>
                    </div>

                    <!-- Bottom Gradient & Controls -->
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/60 to-transparent">
                        <!-- Progress Bar -->
                        <div class="px-4 pb-2">
                            <div class="progress-container relative h-1 bg-white/20 cursor-pointer group"
                                id="progress-container">
                                <div class="progress-bar absolute inset-y-0 left-0 bg-netflix-red" id="progress-bar"
                                    style="width: 0%"></div>
                                <div class="progress-thumb absolute top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity"
                                    id="progress-thumb" style="left: 0%"></div>
                            </div>
                        </div>

                        <!-- Controls -->
                        <div class="flex items-center justify-between px-4 md:px-8 pb-4">
                            <div class="flex items-center gap-3 md:gap-4">
                                <button class="control-btn text-white hover:text-netflix-red" id="play-pause-btn">
                                    <svg class="w-7 h-7 md:w-8 md:h-8" id="play-icon" fill="currentColor"
                                        viewBox="0 0 24 24" style="display: block;">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                    <svg class="w-7 h-7 md:w-8 md:h-8" id="pause-icon" fill="currentColor"
                                        viewBox="0 0 24 24" style="display: none;">
                                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
                                    </svg>
                                </button>
                                <div class="flex items-center gap-2 group">
                                    <button class="control-btn text-white hover:text-netflix-red" id="volume-btn">
                                        <svg class="w-5 h-5 md:w-6 md:h-6" id="volume-icon" fill="currentColor"
                                            viewBox="0 0 24 24" style="display: block;">
                                            <path
                                                d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z" />
                                        </svg>
                                        <svg class="w-5 h-5 md:w-6 md:h-6" id="mute-icon" fill="currentColor"
                                            viewBox="0 0 24 24" style="display: none;">
                                            <path
                                                d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71z" />
                                        </svg>
                                    </button>
                                    <input type="range" min="0" max="1" step="0.1" value="1"
                                        class="volume-slider w-0 group-hover:w-16 md:w-20 opacity-0 group-hover:opacity-100 transition-all duration-300 accent-white"
                                        id="volume-slider">
                                </div>
                                <div class="text-white text-xs md:text-sm font-medium"><span
                                        id="current-time">0:00</span> / <span id="duration">0:00</span></div>
                            </div>
                            <div class="flex items-center gap-2 md:gap-4">
                                <button class="control-btn text-white hover:text-netflix-red hidden md:block"
                                    id="rewind-btn" title="Indietro 10s"><svg class="w-5 h-5 md:w-6 md:h-6"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M11 18V6l-8.5 6 8.5 6zm.5-6l8.5 6V6l-8.5 6z" />
                                    </svg></button>
                                <button class="control-btn text-white hover:text-netflix-red hidden md:block"
                                    id="forward-btn" title="Avanti 10s"><svg class="w-5 h-5 md:w-6 md:h-6"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M4 18l8.5-6L4 6v12zm9-12v12l8.5-6L13 6z" />
                                    </svg></button>
                                <button class="control-btn text-white hover:text-netflix-red" id="fullscreen-btn">
                                    <svg class="w-5 h-5 md:w-6 md:h-6" id="fullscreen-icon" fill="currentColor"
                                        viewBox="0 0 24 24" style="display: block;">
                                        <path
                                            d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z" />
                                    </svg>
                                    <svg class="w-5 h-5 md:w-6 md:h-6" id="exit-fullscreen-icon" fill="currentColor"
                                        viewBox="0 0 24 24" style="display: none;">
                                        <path
                                            d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Center Play Button -->
                    <button
                        class="center-play-btn absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 md:w-20 md:h-20 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-all"
                        id="center-play-btn" style="opacity: 1; pointer-events: auto;">
                        <svg class="w-10 h-10 md:w-12 md:h-12 text-white ml-1" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        <!-- Movie Info Below Video - Full Width Immersive -->
        <div class="w-full px-4 md:px-8 lg:px-16 py-8 md:py-12 bg-[#0f0f0f]">
            <!-- Main Info Row -->
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col lg:flex-row lg:items-start gap-6">
                    <!-- Left: Title & Info -->
                    <div class="flex-1">
                        <!-- Title -->
                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-4">
                            {{ $movie->title }}
                        </h1>

                        <!-- Meta Info -->
                        <div class="flex flex-wrap items-center gap-3 md:gap-4 mb-6">
                            @if ($movie->is_series)
                                <span class="streamit-badge bg-blue-600 text-white text-sm">SERIE TV</span>
                            @else
                                <span class="streamit-badge bg-netflix-red text-white text-sm">FILM</span>
                            @endif
                            @if ($movie->video_quality)
                                <span
                                    class="streamit-badge bg-green-600 text-white text-sm">{{ $movie->video_quality }}</span>
                            @endif
                            @if ($movie->rating)
                                <span
                                    class="streamit-badge bg-yellow-500/20 text-yellow-400 border border-yellow-500/30 text-sm">{{ $movie->rating }}%
                                    Match</span>
                            @endif
                            @if ($movie->year)
                                <span class="text-gray-300 text-lg">{{ $movie->year }}</span>
                            @endif
                            @if ($movie->duration)
                                <span class="text-gray-300 text-lg">{{ $movie->duration }} min</span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap items-center gap-4 mb-6">
                            <a href="{{ route('watch', $movie->slug) }}"
                                class="group inline-flex items-center gap-3 px-8 py-4 bg-white text-black font-bold rounded-lg hover:bg-gray-200 transition-all text-lg">
                                <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                                Riproduci
                            </a>
                            @if ($movie->trailer_url)
                                <button onclick="openTrailerModal()"
                                    class="inline-flex items-center gap-3 px-6 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-lg hover:bg-white/20 transition-all text-lg">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M10 16.5l6-4.5-6-4.5v9z" />
                                    </svg>
                                    Trailer
                                </button>
                            @endif
                            <button type="button" data-watch-btn data-type="my_list"
                                onclick="toggleMovieList({{ $movie->id }}, 'my_list', this)"
                                class="inline-flex items-center justify-center w-14 h-14 bg-white/10 backdrop-blur-sm rounded-full hover:bg-white/20 transition-all">
                                <svg class="w-6 h-6 list-icon" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <svg class="w-6 h-6 list-icon-added hidden text-green-400" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                </svg>
                            </button>
                            <button type="button" data-watch-btn data-type="like"
                                onclick="toggleMovieList({{ $movie->id }}, 'like', this)"
                                class="inline-flex items-center justify-center w-14 h-14 bg-white/10 backdrop-blur-sm rounded-full hover:bg-white/20 transition-all">
                                <svg class="w-6 h-6 like-icon" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M14 10h5m0 0l-2-2m2 2l-2 2M5 14a5 5 0 015-5h4" />
                                </svg>
                                <svg class="w-6 h-6 like-icon-liked hidden text-red-500" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Description -->
                        <p class="text-gray-300 text-lg md:text-xl leading-relaxed max-w-4xl">
                            {{ $movie->description ?: 'Nessuna descrizione disponibile.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Movie Details with Tabs -->
    <section class="max-w-[1440px] mx-auto px-4 md:px-8 py-8 watch-content-section">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="border-b border-white/10 mb-6 watch-tabs">
                    <nav class="flex gap-6 md:gap-8 overflow-x-auto">
                        <button
                            class="tab-btn active text-white font-semibold pb-4 border-b-2 border-netflix-red whitespace-nowrap"
                            data-tab="overview">Panoramica</button>
                        <button class="tab-btn text-gray-400 hover:text-white pb-4 whitespace-nowrap"
                            data-tab="cast">Cast</button>
                        <button class="tab-btn text-gray-400 hover:text-white pb-4 whitespace-nowrap"
                            data-tab="reviews">Recensioni</button>
                    </nav>
                </div>
                <div id="tab-overview" class="tab-content">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6">
                        @if ($movie->director)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Regia</span>
                                <p class="text-white font-medium text-sm md:text-base">{{ $movie->director }}</p>
                            </div>
                        @endif
                        @if ($movie->duration)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Durata</span>
                                <p class="text-white font-medium text-sm md:text-base">{{ $movie->duration }} min</p>
                            </div>
                        @endif
                        @if ($movie->year)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Anno</span>
                                <p class="text-white font-medium text-sm md:text-base">{{ $movie->year }}</p>
                            </div>
                        @endif
                        @if ($movie->category)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Genere</span>
                                <p class="text-white font-medium text-sm md:text-base">{{ $movie->category->name }}
                                </p>
                            </div>
                        @endif
                        @if ($movie->video_quality)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Qualità</span>
                                <p class="text-white font-medium text-sm md:text-base">{{ $movie->video_quality }}</p>
                            </div>
                        @endif
                        @if ($movie->publish_date)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Uscita</span>
                                <p class="text-white font-medium text-sm md:text-base">
                                    {{ \Carbon\Carbon::parse($movie->publish_date)->format('d/m/Y') }}</p>
                            </div>
                        @endif
                        @if ($movie->rating)
                            <div class="detail-card"><span class="text-gray-400 text-xs md:text-sm">Voto</span>
                                <p class="text-white font-medium text-sm md:text-base">{{ $movie->rating }}%</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div id="tab-cast" class="tab-content hidden">
                    @if ($movie->cast)
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
                            @foreach (explode(',', $movie->cast) as $actor)
                                <div class="cast-card flex items-center gap-3 p-3 bg-white/5 rounded-lg">
                                    <div
                                        class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-netflix-red flex items-center justify-center text-white font-bold flex-shrink-0">
                                        {{ strtoupper(substr(trim($actor), 0, 1)) }}</div><span
                                        class="text-white text-sm">{{ trim($actor) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else<p class="text-gray-400">Cast non disponibile.</p>
                    @endif
                </div>
                <div id="tab-reviews" class="tab-content hidden">
                    @auth<div class="bg-white/5 rounded-xl p-4 md:p-6 mb-6">
                            <h3 class="text-lg font-semibold mb-4">Scrivi una recensione</h3>
                            <form id="review-form" class="space-y-4">@csrf<div><label
                                        class="block text-sm mb-2">Valutazione</label>
                                    <div class="flex gap-2" id="star-rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button"
                                                class="star-btn text-2xl text-gray-400 hover:text-yellow-400"
                                                data-rating="{{ $i }}">★</button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="rating-input" value="0">
                                </div>
                                <div><label class="block text-sm mb-2">Il tuo commento</label>
                                    <textarea name="comment" rows="3"
                                        class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-white text-sm md:text-base"
                                        placeholder="Condividi la tua opinione..."></textarea>
                                </div><button type="submit" class="btn-primary">Invia recensione</button>
                            </form>
                    </div>@else<p class="text-gray-400 mb-6"><a href="{{ route('login') }}"
                                class="text-netflix-red hover:underline">Accedi</a> per scrivere una recensione.</p>
                    @endauth
                    <div class="space-y-4" id="reviews-list">
                        @forelse($movie->reviews()->latest()->take(10)->get() as $review)
                            <div class="bg-white/5 rounded-xl p-4">
                                <div class="flex items-start gap-3 md:gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-netflix-red flex items-center justify-center text-white font-bold flex-shrink-0">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}</div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 flex-wrap"><span
                                                class="font-semibold text-white">{{ $review->user->name }}</span>
                                            <div class="flex text-yellow-400 text-sm">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <span
                                                        class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-500' }}">★</span>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-gray-300 mt-2 text-sm md:text-base">{{ $review->comment }}</p>
                                        <p class="text-gray-500 text-xs mt-2">
                                            {{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                        </div>@empty<p class="text-gray-400">Nessuna recensione ancora.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="lg:col-span-1">
                <div class="sticky top-24">
                    <h3 class="text-lg md:text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-netflix-red" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                        </svg>
                        Ti potrebbe piacere
                    </h3>
                    <div class="space-y-3 md:space-y-4">
                        @forelse($relatedMovies->take(5) as $related)
                            <a href="{{ route('watch', $related->slug) }}"
                                class="flex gap-3 group related-sidebar-item p-2 rounded-lg -mx-2">
                                <img src="{{ $related->thumbnail }}" alt="{{ $related->title }}"
                                    class="w-20 md:w-24 h-14 md:h-16 object-cover rounded-lg group-hover:opacity-80 transition-opacity">
                                <div class="flex-1 min-w-0">
                                    <h4
                                        class="text-white font-medium text-sm md:text-base truncate group-hover:text-netflix-red transition-colors">
                                        {{ $related->title }}</h4>
                                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                                        @if ($related->year)
                                            <span>{{ $related->year }}</span>
                                            @endif @if ($related->duration)
                                                <span>{{ $related->duration }} min</span>
                                            @endif
                                    </div>
                                </div>
                        </a>@empty<p class="text-gray-400 text-sm">Nessun contenuto simile.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1440px] mx-auto px-4 md:px-8 pb-12 watch-content-section">
        <h2 class="inline-flex items-center gap-2 text-xl md:text-2xl font-bold mb-6">
            <svg class="w-5 h-5 md:w-6 md:h-6 text-netflix-red" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            Titoli simili
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 md:gap-4">
            @forelse($relatedMovies as $related)
                <article class="movie-tile bg-black/30 group related-movie-card"><a
                        href="{{ route('watch', $related->slug) }}"
                        class="block aspect-[2/3] overflow-hidden rounded-lg"><img src="{{ $related->thumbnail }}"
                            alt="{{ $related->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></a>
                    <div class="p-2 md:p-3">
                        <p
                            class="text-sm font-semibold truncate text-white group-hover:text-netflix-red transition-colors">
                            {{ $related->title }}</p>
                        <p class="text-xs text-gray-300 mt-1">{{ $related->category->name ?? 'Catalogo' }}</p>
                    </div>
            </article>@empty<p class="text-gray-400 col-span-full">Nessun contenuto simile.</p>
            @endforelse
        </div>
    </section>

    @if ($movie->video_url)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                        const e = document.getElementById('video-player'),
                            t = document.getElementById('netflix-player'),
                            r = document.getElementById('player-overlay'),
                            o = document.getElementById('play-pause-btn'),
                            n = document.getElementById('play-icon'),
                            a = document.getElementById('pause-icon'),
                            s = document.getElementById('center-play-btn'),
                            i = document.getElementById('volume-btn'),
                            l = document.getElementById('volume-icon'),
                            c = document.getElementById('mute-icon'),
                            u = document.getElementById('volume-slider'),
                            d = document.getElementById('progress-container'),
                            p = document.getElementById('progress-bar'),
                            m = document.getElementById('progress-thumb'),
                            g = document.getElementById('current-time'),
                            v = document.getElementById('duration'),
                            f = document.getElementById('fullscreen-btn'),
                            h = document.getElementById('fullscreen-icon'),
                            y = document.getElementById('exit-fullscreen-icon'),
                            w = document.getElementById('rewind-btn'),
                            b = document.getElementById('forward-btn');
                        let k, T = !0;

                        function S(e) {
                            return isNaN(e) || !isFinite(e) ? '0:00' : Math.floor(e / 60) + ':' + Math.floor(e % 60).toString()
                                .padStart(2, '0')
                        }

                        function x() {
                            T || (r.style.opacity = '1', r.style.pointerEvents = 'auto', T = !0), clearTimeout(k), e.paused || (
                                k = setTimeout(() => {
                                    E()
                                }, 3e3))
                        }

                        function E() {
                            e.paused || (r.style.opacity = '0', r.style.pointerEvents = 'none', T = !1)
                        }

                        function P() {
                            e.paused ? e.play().catch(() => {}) : e.pause()
                        }

                        function C() {
                            e.paused ? (n.style.display = 'block', a.style.display = 'none', s.style.opacity = '1', s.style
                                .pointerEvents = 'auto', r.style.opacity = '1', r.style.pointerEvents = 'auto', T = !0) : (n
                                .style.display = 'none', a.style.display = 'block', s.style.opacity = '0', s.style
                                .pointerEvents = 'none', k = setTimeout(() => {
                                    E()
                                }, 3e3))
                        }

                        function M() {
                            if (!e.duration || isNaN(e.duration)) return;
                            const t = (e.currentTime / e.duration) * 100;
                            p.style.width = t + '%', m.style.left = t + '%', g.textContent = S(e.currentTime)
                        }

                        function I(e) {
                            if (!e.duration || isNaN(e.duration)) return;
                            const t = d.getBoundingClientRect();
                            e.currentTime = Math.max(0, Math.min(e.duration, (e.clientX - t.left) / t.width) * e.duration)
                        }

                        function A() {
                            e.muted = !e.muted, L()
                        }

                        function L() {
                            e.muted || 0 === e.volume ? (l.style.display = 'none', c.style.display = 'block') : (l.style
                                .display = 'block', c.style.display = 'none')
                        }

                        function O(e) {
                            e.volume = e.target.value, 0 === e.volume && (e.muted = !0), L()
                        }

                        function R() {
                            document.fullscreenElement ? t.requestFullscreen().catch(() => {}) : document.exitFullscreen()
                                .catch(() => {})
                        }

                        function D() {
                            document.fullscreenElement ? (h.style.display = 'none', y.style.display = 'block') : (h.style
                                .display = 'block', y.style.display = 'none')
                        }

                        function N(e) {
                            if (!e.duration || isNaN(e.duration)) return;
                            e.currentTime = Math.max(0, Math.min(e.duration, e.currentTime + e))
                        }
                        e.addEventListener('play', C), e.addEventListener('pause', C), e.addEventListener('timeupdate', M), e
                            .addEventListener('loadedmetadata', () => {
                                v.textContent = S(e.duration), C()
                            }), e.addEventListener('click', e => {
                                e.preventDefault(), P()
                            }), e.addEventListener('dblclick', e => {
                                e.preventDefault(), R()
                            }), e.addEventListener('mousemove', x), r.addEventListener('mousemove', x), r.addEventListener(
                                'mouseenter', x), o.addEventListener('click', e => {
                                e.stopPropagation(), P()
                            }), s.addEventListener('click', e => {
                                e.stopPropagation(), P()
                            }), i.addEventListener('click', e => {
                                e.stopPropagation(), A()
                            }), u.addEventListener('input', O), u.addEventListener('click', e => e.stopPropagation()), d
                            .addEventListener('click', e => {
                                e.stopPropagation(), I(e)
                            }), d.addEventListener('mousemove', e => {
                                const t = d.getBoundingClientRect();
                                m.style.left = Math.max(0, Math.min(1, (e.clientX - t.left) / t.width)) * 100 + '%'
                            }), d.addEventListener('mouseleave', () => {
                                e.duration && !isNaN(e.duration) && (m.style.left = (e.currentTime / e.duration) * 100 +
                                    '%')
                            }), f.addEventListener('click', e => {
                                e.stopPropagation(), R()
                            }), document.addEventListener('fullscreenchange', D), w && w.addEventListener('click', e => {
                                e.stopPropagation(), N(-10)
                            }), b && b.addEventListener('click', e => {
                                e.stopPropagation(), N(10)
                            }), document.addEventListener('keydown', e => {
                                if ('INPUT' === e.target.tagName || 'TEXTAREA' === e.target.tagName) switch (e.key) {
                                    case ' ':
                                    case 'k':
                                        e.preventDefault(), P();
                                        break;
                                    case 'ArrowLeft':
                                    case 'j':
                                        e.preventDefault(), N(-10);
                                        break;
                                    case 'ArrowRight':
                                    case 'l':
                                        e.preventDefault(), N(10);
                                        break;
                                    case 'ArrowUp':
                                        e.preventDefault(), e.volume = Math.min(1, e.volume + .1), u.value = e.volume;
                                        break;
                                    case 'ArrowDown':
                                        e.preventDefault(), e.volume = Math.max(0, e.volume - .1), u.value = e.volume;
                                        break;
                                    case 'm':
                                        e.preventDefault(), A();
                                        break;
                                    case 'f':
                                        e.preventDefault(), R();
                                        break;
                                    case 'Escape':
                                        document.fullscreenElement && document.exitFullscreen()
                                }
                                x(), L(), D()
                            })
        </script>
        <style>
            .netflix-player {
                aspect-ratio: 16/9;
                max-height: 85vh
            }

            .netflix-player video {
                object-fit: contain;
                background: #000
            }

            .control-btn {
                transition: transform .15s ease, color .15s ease
            }

            .control-btn:hover {
                transform: scale(1.1)
            }

            .center-play-btn {
                backdrop-filter: blur(4px)
            }

            .volume-slider {
                -webkit-appearance: none;
                appearance: none;
                height: 4px;
                background: rgba(255, 255, 255, .3);
                border-radius: 2px;
                cursor: pointer
            }

            .volume-slider::-webkit-slider-thumb {
                -webkit-appearance: none;
                width: 12px;
                height: 12px;
                background: #fff;
                border-radius: 50%;
                cursor: pointer
            }

            .progress-container:hover .progress-bar {
                background: #e50914
            }

            .progress-thumb {
                width: 14px;
                height: 14px;
                transition: left .1s ease
            }
        </style>
    @endif

    <script>
        function toggleMovieList(e, t, r) {
            fetch('{{ route('movie-list.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    movie_id: e,
                    type: t
                })
            }).then(e => e.json()).then(e => {
                if (!e.success) return;
                const n = 'added' === e.action;
                'my_list' === t && r.querySelector('.list-icon') && (r.querySelector('.list-icon').classList.toggle(
                    'hidden', n), r.querySelector('.list-icon-added').classList.toggle('hidden', !n));
                'like' === t && r.querySelector('.like-icon') && (r.querySelector('.like-icon').classList.toggle(
                    'hidden', n), r.querySelector('.like-icon-liked').classList.toggle('hidden', !n));
                r.classList.toggle('is-active', n)
            }).catch(() => {})
        }

        function openTrailerModal() {
            const e = '{{ $movie->trailer_embed_url ?? '' }}',
                t = document.getElementById('trailer-modal'),
                r = document.getElementById('trailer-iframe');
            e && t && r && (r.src = e + '?autoplay=1', t.classList.remove('hidden'), document.getElementById('video-player')
                ?.pause())
        }

        function hydrateWatchButtons() {
            document.querySelectorAll('[data-watch-btn]').forEach(e => {
                fetch('{{ route('movie-list.check', $movie->id) }}').then(t => t.json()).then(t => {
                    const r = e.getAttribute('data-type'),
                        n = 'my_list' === r ? t.in_list : t.liked;
                    e.classList.toggle('is-active', n);
                    if ('my_list' === r) {
                        e.querySelector('.list-icon') && (e.querySelector('.list-icon').classList.toggle(
                            'hidden', n), e.querySelector('.list-icon-added').classList.toggle(
                            'hidden', !n))
                    } else if ('like' === r) {
                        e.querySelector('.like-icon') && (e.querySelector('.like-icon').classList.toggle(
                            'hidden', n), e.querySelector('.like-icon-liked').classList.toggle(
                            'hidden', !n))
                    }
                }).catch(() => {})
            })
        }
        hydrateWatchButtons();
        document.querySelectorAll('.tab-btn').forEach(e => {
            e.addEventListener('click', () => {
                const t = e.dataset.tab;
                document.querySelectorAll('.tab-btn').forEach(e => {
                    e.classList.remove('active', 'text-white');
                    e.classList.add('text-gray-400')
                });
                e.classList.add('active', 'text-white');
                e.classList.remove('text-gray-400');
                document.querySelectorAll('.tab-content').forEach(e => e.classList.add('hidden'));
                document.getElementById('tab-' + t).classList.remove('hidden')
            })
        });
        const starButtons = document.querySelectorAll('.star-btn'),
            ratingInput = document.getElementById('rating-input');
        if (starButtons && ratingInput) {
            starButtons.forEach(e => {
                e.addEventListener('click', () => {
                    ratingInput.value = e.dataset.rating;
                    updateStars(e.dataset.rating)
                });
                e.addEventListener('mouseenter', () => {
                    updateStars(e.dataset.rating)
                })
            });
            document.getElementById('star-rating').addEventListener('mouseleave', () => {
                updateStars(ratingInput.value)
            });

            function updateStars(e) {
                starButtons.forEach((t, r) => {
                    r < e ? (t.classList.remove('text-gray-400'), t.classList.add('text-yellow-400')) : (t.classList
                        .remove('text-yellow-400'), t.classList.add('text-gray-400'))
                })
            }
        }
        const reviewForm = document.getElementById('review-form');
        reviewForm && reviewForm.addEventListener('submit', e => {
            e.preventDefault();
            const t = new FormData(reviewForm);
            t.append('movie_id', {{ $movie->id }});
            fetch('{{ route('reviews.store') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: t
            }).then(e => e.json()).then(e => {
                if (e.success) {
                    alert('Grazie! La tua recensione è stata inviata.');
                    reviewForm.reset();
                    updateStars(0)
                } else alert('Errore.')
            }).catch(() => {
                alert('Errore.')
            })
        });
    </script>
</x-layout>
