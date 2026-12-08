<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Importa Film</h1>
            <p class="text-gray-400 mt-1">Importa film automaticamente da TMDB o OMDb</p>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if (session('info'))
        <div class="bg-blue-500/20 border border-blue-500/50 text-blue-400 px-4 py-3 rounded-xl mb-6">
            {{ session('info') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- API Configuration -->
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                        </path>
                    </svg>
                    Configurazione API
                </h2>

                <form action="{{ route('admin.import.saveKeys') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">TMDB API Key</label>
                        <input type="text" name="tmdb_api_key" value="{{ $settings['tmdb_api_key'] }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                            placeholder="Chiave API TMDB">
                        <a href="https://www.themoviedb.org/settings/api" target="_blank"
                            class="text-xs text-netflix-red hover:underline">Ottieni una chiave</a>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">OMDb API Key</label>
                        <input type="text" name="omdb_api_key" value="{{ $settings['omdb_api_key'] }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                            placeholder="Chiave API OMDb">
                        <a href="https://www.omdbapi.com/apikey.aspx" target="_blank"
                            class="text-xs text-netflix-red hover:underline">Ottieni una chiave</a>
                    </div>

                    <button type="submit"
                        class="w-full py-3 rounded-lg bg-gray-800 hover:bg-gray-700 text-white font-semibold transition-colors">
                        Salva Chiavi
                    </button>
                </form>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
                <h3 class="font-semibold text-white mb-4">Statistiche</h3>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div class="bg-gray-800/50 rounded-lg p-3">
                        <p class="text-2xl font-bold text-netflix-red">{{ \App\Models\Movie::count() }}</p>
                        <p class="text-xs text-gray-400">Film Totali</p>
                    </div>
                    <div class="bg-gray-800/50 rounded-lg p-3">
                        <p class="text-2xl font-bold text-green-500">
                            {{ \App\Models\Movie::where('is_featured', true)->count() }}</p>
                        <p class="text-xs text-gray-400">In Evidenza</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Import -->
        <div class="lg:col-span-2">
            <!-- Search Form -->
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Cerca Film
                </h2>

                <form action="{{ route('admin.import.search') }}" method="GET" class="space-y-4">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <input type="text" name="query"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                placeholder="Cerca un film..." required>
                        </div>
                        <select name="source"
                            class="px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                            <option value="omdb" class="bg-gray-800"
                                {{ $settings['omdb_api_key'] ? '' : 'disabled' }}>OMDb</option>
                            <option value="tmdb" class="bg-gray-800"
                                {{ $settings['tmdb_api_key'] ? '' : 'disabled' }}>TMDB</option>
                        </select>
                        <button type="submit"
                            class="px-6 py-3 bg-netflix-red hover:bg-netflix-red-hover text-white font-semibold rounded-lg transition-colors">
                            Cerca
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search Results -->
            @php
                $displayResults = isset($results)
                    ? $results
                    : (session('search_results')
                        ? session('search_results')
                        : []);
            @endphp
            @if (count($displayResults) > 0)
                <form action="{{ route('admin.import.store') }}" method="POST">
                    @csrf
                    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-white">Risultati ({{ count($displayResults) }})</h2>
                            <div class="flex items-center gap-4">
                                <select name="category_id"
                                    class="px-4 py-2 bg-black/30 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:border-netflix-red"
                                    required>
                                    <option value="" class="bg-gray-800">Seleziona categoria</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" class="bg-gray-800">{{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg text-sm transition-colors">
                                    Importa Selezionati
                                </button>
                            </div>
                        </div>

                        <!-- Video URL Options -->
                        <div class="mb-4 p-4 bg-gray-800/50 rounded-lg">
                            <div class="flex items-center gap-4 mb-3">
                                <input type="checkbox" name="use_sample_videos" id="use_sample_videos" value="1" checked
                                    class="w-4 h-4 text-netflix-red bg-gray-700 border-gray-600 rounded focus:ring-netflix-red">
                                <label for="use_sample_videos" class="text-sm text-gray-300">
                                    Usa video di esempio (video reali da Google)
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block text-sm text-gray-400 mb-1">OPZIONALE: URL video personalizzato</label>
                                <input type="url" name="video_url" 
                                    class="w-full px-3 py-2 bg-black/30 border border-gray-700 rounded-lg text-white text-sm placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                    placeholder="https://example.com/video.mp4">
                                <p class="text-xs text-gray-500 mt-1">Inserisci un URL video MP4 personalizzato per tutti i film importati</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 max-h-96 overflow-y-auto">
                            @foreach ($displayResults as $result)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="selected_movies[]" value="{{ json_encode($result) }}"
                                        class="peer sr-only">
                                    <div
                                        class="border border-gray-700 rounded-lg overflow-hidden hover:border-netflix-red peer-checked:border-netflix-red transition-colors relative">
                                        @if ($result['poster'])
                                            <img src="{{ $result['poster'] }}" alt="{{ $result['title'] }}"
                                                class="w-full aspect-[2/3] object-cover">
                                        @else
                                            <div
                                                class="w-full aspect-[2/3] bg-gray-800 flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z">
                                                    </path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="p-2">
                                            <p class="text-sm text-white font-medium truncate">{{ $result['title'] }}
                                            </p>
                                            <p class="text-xs text-gray-400">{{ $result['year'] }}</p>
                                        </div>
                                        <div
                                            class="absolute top-2 right-2 w-5 h-5 bg-netflix-red rounded-full flex items-center justify-center opacity-0 peer-checked:opacity-100">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            @endif

            <!-- Manual Import -->
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Importazione Manuale
                </h2>

                <p class="text-gray-400 text-sm mb-4">
                    Formato: <code class="bg-gray-800 px-2 py-1 rounded text-xs">Titolo|Thumbnail|Video
                        URL|Descrizione</code>
                </p>

                <form action="{{ route('admin.import.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="source" value="manual">

                    <div class="mb-4">
                        <select name="category_id"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red"
                            required>
                            <option value="" class="bg-gray-800">Seleziona una categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" class="bg-gray-800">{{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Video URL Options -->
                    <div class="mb-4 p-4 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center gap-4 mb-3">
                            <input type="checkbox" name="use_sample_videos" id="use_sample_videos_manual" value="1" checked
                                class="w-4 h-4 text-netflix-red bg-gray-700 border-gray-600 rounded focus:ring-netflix-red">
                            <label for="use_sample_videos_manual" class="text-sm text-gray-300">
                                Usa video di esempio (video reali da Google)
                            </label>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm text-gray-400 mb-1">OPZIONALE: URL video personalizzato</label>
                            <input type="url" name="video_url" 
                                class="w-full px-3 py-2 bg-black/30 border border-gray-700 rounded-lg text-white text-sm placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                placeholder="https://example.com/video.mp4">
                            <p class="text-xs text-gray-500 mt-1">Inserisci un URL video MP4 personalizzato per tutti i film importati</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <textarea name="movies" rows="6"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red font-mono text-sm"
                            placeholder="Stranger Things|https://example.com/thumb.jpg|https://example.com/video.mp4|Descrizione..."></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-gray-800 hover:bg-gray-700 text-white font-semibold transition-colors">
                        Importa Manuale
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin>
