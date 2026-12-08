<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Aggiungi Nuovo Film</h1>
                <p class="text-gray-400 mt-1">Inserisci un nuovo film nel catalogo</p>
            </div>
            <a href="{{ route('admin.movies.index') }}"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
                Annulla
            </a>
        </div>
    </div>

    <!-- OMDb Search Section -->
    <div
        class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-700/50 bg-black/20">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cerca su OMDb
            </h3>
        </div>
        <div class="p-6">
            <div class="flex gap-4">
                <div class="flex-1 relative">
                    <input type="text" id="omdbSearch"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                        placeholder="Cerca un film (es. Titanic, Avatar, The Matrix...)">
                    <div id="searchLoading" class="hidden absolute right-3 top-3">
                        <svg class="animate-spin h-5 w-5 text-netflix-red" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>
                </div>
                <button type="button" onclick="searchOmdb()"
                    class="px-6 py-3 bg-netflix-red hover:bg-netflix-red-hover text-white font-semibold rounded-xl transition-colors">
                    Cerca
                </button>
            </div>

            <!-- Search Results -->
            <div id="searchResults" class="mt-4 hidden">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4" id="resultsGrid">
                    <!-- Results will be inserted here -->
                </div>
            </div>

            <!-- No API Key Warning -->
            <div id="noApiKeyWarning" class="mt-4 p-4 bg-yellow-500/20 border border-yellow-500/50 rounded-xl hidden">
                <p class="text-yellow-400 text-sm">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    Per cercare film da OMDb, configura prima la chiave API nelle
                    <a href="{{ route('admin.settings.index') }}"
                        class="underline hover:text-yellow-300">impostazioni</a>.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data" id="movieForm">
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="xl:col-span-2 space-y-6">
                <!-- Basic Info Card -->
                <div
                    class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-700/50 bg-black/20">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                            Informazioni Base
                        </h3>
                    </div>
                    <div class="p-6 space-y-5">
                        <!-- Title -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    Titolo Film <span class="text-netflix-red">*</span>
                                </label>
                                <input type="text" name="title" id="title" required
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="Inserisci il titolo" oninput="generateSlug()">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    Slug <span class="text-netflix-red">*</span>
                                </label>
                                <input type="text" name="slug" id="slug" required
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="slug-film">
                            </div>
                        </div>

                        <!-- Category & Status -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    Categoria <span class="text-netflix-red">*</span>
                                </label>
                                <select name="category_id" id="category_id" required
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all">
                                    <option value="" class="bg-gray-800">Seleziona</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" class="bg-gray-800">{{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Stato</label>
                                <select name="status"
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all">
                                    <option value="publish" class="bg-gray-800" selected>Pubblicato</option>
                                    <option value="draft" class="bg-gray-800">Bozza</option>
                                    <option value="pending" class="bg-gray-800">In attesa</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Anno</label>
                                <input type="number" name="year" id="year"
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    value="{{ date('Y') }}">
                            </div>
                        </div>

                        <!-- Duration & Rating -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Durata (minuti)</label>
                                <input type="number" name="duration" id="duration"
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="120">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Rating (%)</label>
                                <input type="number" name="rating" id="rating" max="100"
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="98" value="0">
                            </div>
                        </div>

                        <!-- Tags -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Tag / Keywords</label>
                            <input type="text" name="tags" id="tags"
                                class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                placeholder="azione, avventura, fantascienza">
                        </div>
                    </div>
                </div>

                <!-- Media Card -->
                <div
                    class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-700/50 bg-black/20">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            Media
                        </h3>
                    </div>
                    <div class="p-6 space-y-5">
                        <!-- Thumbnail -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                URL Poster/Miniatura <span class="text-netflix-red">*</span>
                            </label>
                            <div class="flex gap-3">
                                <input type="url" name="thumbnail" id="thumbnailInput" required
                                    class="flex-1 px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="https://..." oninput="updatePreview()">
                                <button type="button" onclick="previewImage()"
                                    class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-xl transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Video URL -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                URL Video (MP4) <span class="text-netflix-red">*</span>
                            </label>
                            <input type="url" name="video_url" id="videoUrl" required
                                class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                placeholder="https://...">
                            <!-- Quick Select -->
                            <div class="mt-3 p-4 bg-black/30 rounded-xl border border-gray-700/50">
                                <p class="text-gray-400 text-xs font-medium mb-3">Video di esempio gratuiti:</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button"
                                        onclick="setVideoUrl('https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4')"
                                        class="text-left px-3 py-2 text-xs text-gray-400 hover:text-white hover:bg-gray-700/50 rounded-lg transition-colors">
                                        🎬 Big Buck Bunny
                                    </button>
                                    <button type="button"
                                        onclick="setVideoUrl('https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4')"
                                        class="text-left px-3 py-2 text-xs text-gray-400 hover:text-white hover:bg-gray-700/50 rounded-lg transition-colors">
                                        🎬 Elephant's Dream
                                    </button>
                                    <button type="button"
                                        onclick="setVideoUrl('https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4')"
                                        class="text-left px-3 py-2 text-xs text-gray-400 hover:text-white hover:bg-gray-700/50 rounded-lg transition-colors">
                                        🎬 For Bigger Blazes
                                    </button>
                                    <button type="button"
                                        onclick="setVideoUrl('https://www.w3schools.com/html/mov_bbb.mp4')"
                                        class="text-left px-3 py-2 text-xs text-gray-400 hover:text-white hover:bg-gray-700/50 rounded-lg transition-colors">
                                        🎬 W3Schools Sample
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Video Preview -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Anteprima Video</label>
                            <video id="videoPreview" controls
                                class="w-full rounded-xl max-h-64 bg-black border border-gray-700/50">
                                <source src="" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>

                <!-- Description Card -->
                <div
                    class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-700/50 bg-black/20">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Descrizione
                        </h3>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Trama del Film</label>
                            <textarea name="description" id="description" rows="5"
                                class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                placeholder="Scrivi la trama del film..."></textarea>
                        </div>

                        <!-- Cast & Crew -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Regista</label>
                                <input type="text" name="director" id="director"
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="Nome regista">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Cast</label>
                                <input type="text" name="cast" id="cast"
                                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20 transition-all"
                                    placeholder="Attore 1, Attore 2, ...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4">
                    <button type="submit" name="status" value="publish"
                        class="flex-1 py-4 bg-gradient-to-r from-netflix-red to-red-700 hover:from-netflix-red-hover hover:to-red-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-netflix-red/20 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Pubblica Film
                    </button>
                    <button type="submit" name="status" value="draft"
                        class="py-4 px-8 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded-xl transition-colors flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                            </path>
                        </svg>
                        Salva Bozze
                    </button>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Preview Card -->
                <div
                    class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden sticky top-8">
                    <div class="px-6 py-4 border-b border-gray-700/50 bg-black/20">
                        <h3 class="text-lg font-semibold text-white">Anteprima</h3>
                    </div>
                    <div class="p-6">
                        <!-- Poster -->
                        <div class="relative rounded-xl overflow-hidden mb-4 aspect-[2/3] bg-gray-800">
                            <img id="posterPreview"
                                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 600'%3E%3Crect fill='%231a1a1a' width='400' height='600'/%3E%3Ctext fill='%23666' font-family='sans-serif' font-size='24' x='50%25' y='50%25' text-anchor='middle' dy='.3em'%3EPoster%3C/text%3E%3C/svg%3E"
                                class="w-full h-full object-cover" alt="Preview">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-4">
                                <span id="previewCategory"
                                    class="inline-block px-2 py-0.5 bg-netflix-red/80 text-white text-xs rounded">Categoria</span>
                                <h4 id="previewTitle" class="text-white font-bold text-lg mt-2 line-clamp-2">Titolo
                                    Film</h4>
                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-300">
                                    <span id="previewYear">2024</span>
                                    <span class="text-gray-600">•</span>
                                    <span id="previewDuration">0 min</span>
                                    <span class="text-gray-600">•</span>
                                    <span id="previewRating" class="text-yellow-400">0%</span>
                                </div>
                            </div>
                            <div id="featuredBadge" class="absolute top-3 right-3 hidden">
                                <span
                                    class="bg-yellow-500 text-black text-xs font-bold px-2 py-1 rounded">FEATURED</span>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between items-center py-2 border-b border-gray-700/30">
                                <span class="text-gray-400">Stato</span>
                                <span id="previewStatus" class="text-green-400 font-medium">Pubblicato</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-700/30">
                                <span class="text-gray-400">Slug</span>
                                <span id="previewSlug" class="text-gray-300 text-xs">slug-film</span>
                            </div>
                        </div>

                        <!-- Featured Toggle -->
                        <div class="mt-4 pt-4 border-t border-gray-700/50">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="is_featured" id="is_featured"
                                    onchange="updateFeatured()" class="sr-only peer">
                                <div
                                    class="relative w-11 h-6 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-netflix-red">
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-300">In evidenza</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        // OMDb Search
        async function searchOmdb() {
            const query = document.getElementById('omdbSearch').value.trim();
            if (query.length < 2) return;

            const loading = document.getElementById('searchLoading');
            const resultsDiv = document.getElementById('searchResults');
            const resultsGrid = document.getElementById('resultsGrid');
            const warning = document.getElementById('noApiKeyWarning');

            loading.classList.remove('hidden');
            warning.classList.add('hidden');
            resultsDiv.classList.add('hidden');

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(`/admin/movies/search-omdb?query=${encodeURIComponent(query)}`, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    credentials: 'include',
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    loading.classList.add('hidden');
                    if (response.redirected) {
                        window.location.href = response.url;
                        return;
                    }
                    console.error('Non-JSON response:', await response.text());
                    alert('Errore del server. Controlla la console per i dettagli.');
                    return;
                }

                const data = await response.json();

                loading.classList.add('hidden');

                if (data.error) {
                    if (data.error.includes('API')) {
                        warning.classList.remove('hidden');
                    } else {
                        alert(data.error);
                    }
                    return;
                }

                if (data.results && data.results.length > 0) {
                    resultsGrid.innerHTML = data.results.map(movie => `
                        <div class="movie-result cursor-pointer group" onclick="selectMovie('${movie.imdb_id}')">
                            <div class="relative rounded-lg overflow-hidden aspect-[2/3] bg-gray-800">
                                <img src="${movie.poster || 'data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 200 300%27%3E%3Crect fill=%27%231a1a1a%27 width=%27200%27 height=%27300%27/%3E%3Ctext fill=%27%23666%27 font-family=%27sans-serif%27 font-size=%2716%27 x=%2750%25%27 y=%2750%25%27 text-anchor=%27middle%27 dy=%27.3em%27%3ENo Image%3C/text%3E%3C/svg%3E'}" 
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-2 truncate">${movie.title}</p>
                            <p class="text-xs text-gray-500">${movie.year}</p>
                        </div>
                    `).join('');
                    resultsDiv.classList.remove('hidden');
                } else {
                    alert('Nessun risultato trovato');
                }
            } catch (error) {
                loading.classList.add('hidden');
                console.error('Search error:', error);
                alert('Errore nella ricerca');
            }
        }

        async function selectMovie(imdbId) {
            const loading = document.getElementById('searchLoading');
            loading.classList.remove('hidden');

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(`/admin/movies/get-omdb-details?imdb_id=${imdbId}`, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    credentials: 'include',
                });

                const data = await response.json();

                loading.classList.add('hidden');

                if (data.error) {
                    alert(data.error);
                    return;
                }

                // Fill form fields
                document.getElementById('title').value = data.title || '';
                document.getElementById('slug').value = (data.title || '').toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .trim();
                document.getElementById('year').value = data.year || new Date().getFullYear();
                document.getElementById('duration').value = data.duration || '';
                document.getElementById('rating').value = data.rating || 0;
                document.getElementById('description').value = data.description || '';
                document.getElementById('director').value = data.director || '';
                document.getElementById('cast').value = data.cast || '';
                document.getElementById('tags').value = data.genre || '';
                document.getElementById('thumbnailInput').value = data.poster || '';

                // Update preview
                generateSlug();
                updatePreview();
                updateAllPreviews();

                // Hide search results
                document.getElementById('searchResults').classList.add('hidden');
                document.getElementById('omdbSearch').value = '';

            } catch (error) {
                loading.classList.add('hidden');
                console.error('Error:', error);
                alert('Errore nel recupero dettagli');
            }
        }

        function generateSlug() {
            const title = document.getElementById('title').value;
            const slug = title.toLowerCase()
                .replace(/[àáâãäå]/g, 'a')
                .replace(/[èéêë]/g, 'e')
                .replace(/[ìíîï]/g, 'i')
                .replace(/[òóôõö]/g, 'o')
                .replace(/[ùúûü]/g, 'u')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
            document.getElementById('slug').value = slug;
            document.getElementById('previewSlug').textContent = slug || 'slug-film';
            document.getElementById('previewTitle').textContent = title || 'Titolo Film';
        }

        function updatePreview() {
            const thumbnail = document.getElementById('thumbnailInput').value;
            const posterPreview = document.getElementById('posterPreview');
            if (thumbnail) {
                posterPreview.src = thumbnail;
                posterPreview.onerror = function() {
                    this.src =
                        "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 600'%3E%3Crect fill='%231a1a1a' width='400' height='600'/%3E%3Ctext fill='%23666' font-family='sans-serif' font-size='24' x='50%25' y='50%25' text-anchor='middle' dy='.3em'%3EError%3C/text%3E%3C/svg%3E";
                };
            }
        }

        function previewImage() {
            const thumbnail = document.getElementById('thumbnailInput').value;
            if (thumbnail) window.open(thumbnail, '_blank');
        }

        function setVideoUrl(url) {
            document.getElementById('videoUrl').value = url;
            const video = document.getElementById('videoPreview');
            video.src = url;
            video.load();
        }

        document.getElementById('videoUrl').addEventListener('input', function() {
            const video = document.getElementById('videoPreview');
            video.src = this.value;
        });

        function updateFeatured() {
            const isFeatured = document.getElementById('is_featured').checked;
            const badge = document.getElementById('featuredBadge');
            badge.classList.toggle('hidden', !isFeatured);
        }

        function updateAllPreviews() {
            // Category
            const categorySelect = document.getElementById('category_id');
            if (categorySelect) {
                const text = categorySelect.options[categorySelect.selectedIndex]?.text || 'Categoria';
                document.getElementById('previewCategory').textContent = text;
            }

            // Year
            const year = document.getElementById('year').value;
            document.getElementById('previewYear').textContent = year || '2024';

            // Duration
            const duration = document.getElementById('duration').value;
            document.getElementById('previewDuration').textContent = (duration || '0') + ' min';

            // Rating
            const rating = document.getElementById('rating').value;
            document.getElementById('previewRating').textContent = (rating || '0') + '%';
        }

        // Add event listeners
        document.querySelector('select[name="category_id"]').addEventListener('change', updateAllPreviews);
        document.querySelector('input[name="year"]').addEventListener('input', updateAllPreviews);
        document.querySelector('input[name="duration"]').addEventListener('input', updateAllPreviews);
        document.querySelector('input[name="rating"]').addEventListener('input', updateAllPreviews);
        document.querySelector('select[name="status"]').addEventListener('change', function() {
            const statusEl = document.getElementById('previewStatus');
            const status = this.value;
            if (status === 'publish') {
                statusEl.textContent = 'Pubblicato';
                statusEl.className = 'text-green-400 font-medium';
            } else if (status === 'draft') {
                statusEl.textContent = 'Bozza';
                statusEl.className = 'text-gray-400 font-medium';
            } else {
                statusEl.textContent = 'In attesa';
                statusEl.className = 'text-yellow-400 font-medium';
            }
        });

        // Search on Enter
        document.getElementById('omdbSearch').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchOmdb();
            }
        });
    </script>
</x-admin>
