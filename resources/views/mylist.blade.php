<x-layout>
    <section class="max-w-[1440px] mx-auto px-4 md:px-8 py-10 space-y-8">
        <header class="section-shell p-6 md:p-8">
            <h1 class="inline-flex items-center gap-2 text-3xl md:text-5xl font-black">
                <svg class="w-8 h-8 md:w-10 md:h-10 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 4h12v16l-6-3-6 3V4z" />
                </svg>
                La mia lista
            </h1>
            <p class="text-muted mt-3">I titoli che hai salvato per guardarli quando vuoi.</p>
        </header>

        @if ($movies->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach ($movies as $movie)
                    <article class="movie-tile bg-black/30">
                        <a href="{{ route('watch', $movie->slug) }}" class="block aspect-[2/3]">
                            <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                        </a>
                        <div class="p-3 space-y-2">
                            <p class="text-sm font-semibold truncate">{{ $movie->title }}</p>
                            <div class="flex items-center justify-between text-xs text-gray-300">
                                <span>{{ $movie->year ?? '----' }}</span>
                                <button type="button" onclick="toggleMovieList({{ $movie->id }}, this)" class="list-toggle-btn is-active inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 12h12" />
                                    </svg>
                                    Rimuovi
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="section-shell p-12 text-center">
                <h2 class="text-2xl font-bold">La tua lista e vuota</h2>
                <p class="text-muted mt-3">Aggiungi film e serie durante la navigazione per ritrovarli qui.</p>
                <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2 mt-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    Scopri il catalogo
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
                body: JSON.stringify({ movie_id: movieId, type: 'my_list' })
            })
            .then((response) => response.json())
            .then((data) => {
                if (!data.success) {
                    return;
                }

                if (data.action === 'removed') {
                    window.location.reload();
                }
            })
            .catch(() => {});
        }
    </script>
</x-layout>
