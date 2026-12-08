<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Modifica Pubblicità</h1>
            <p class="text-gray-400 mt-1">Modifica: {{ $ad->title }}</p>
        </div>
        <a href="{{ route('admin.ads.index') }}"
            class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded-lg transition-colors flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Torna alla lista
        </a>
    </div>

    <form action="{{ route('admin.ads.update', $ad) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                </svg>
                Informazioni Base
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Titolo</label>
                    <input type="text" name="title" value="{{ $ad->title }}" required
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Tipo di Pubblicità</label>
                    <select name="type" id="adType" required
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                        <option value="banner" {{ $ad->type == 'banner' ? 'selected' : '' }} class="bg-gray-800">Banner</option>
                        <option value="video_preroll" {{ $ad->type == 'video_preroll' ? 'selected' : '' }} class="bg-gray-800">Video Pre-roll</option>
                        <option value="video_midroll" {{ $ad->type == 'video_midroll' ? 'selected' : '' }} class="bg-gray-800">Video Mid-roll</option>
                        <option value="sidebar" {{ $ad->type == 'sidebar' ? 'selected' : '' }} class="bg-gray-800">Sidebar</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Posizione (opzionale)</label>
                    <input type="text" name="position" value="{{ $ad->position }}"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Priorità</label>
                    <input type="number" name="priority" value="{{ $ad->priority }}" min="0"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>
            </div>

            <div class="mt-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $ad->is_active ? 'checked' : '' }}
                        class="w-5 h-5 text-netflix-red bg-gray-700 border-gray-600 rounded focus:ring-netflix-red">
                    <span class="ml-3 text-gray-300">Pubblicità attiva</span>
                </label>
            </div>
        </div>

        <!-- Banner/Image Section -->
        <div id="imageSection" class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Immagine / Video
            </h2>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">URL Immagine</label>
                    <input type="url" name="image_url" value="{{ $ad->image_url }}"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>

                <div id="videoUrlField" class="{{ !in_array($ad->type, ['video_preroll', 'video_midroll']) ? 'hidden' : '' }}">
                    <label class="block text-sm font-medium text-gray-400 mb-2">URL Video</label>
                    <input type="url" name="video_url" value="{{ $ad->video_url }}"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">URL Clic (Link)</label>
                    <input type="url" name="click_url" value="{{ $ad->click_url }}"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>
            </div>
        </div>

        <!-- Video Ad Section -->
        <div id="videoSection" class="{{ !in_array($ad->type, ['video_preroll', 'video_midroll']) ? 'hidden' : '' }} bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                Impostazioni Video Ad
            </h2>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Durata (secondi)</label>
                    <input type="number" name="duration" value="{{ $ad->duration ?? 30 }}" min="1"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>
            </div>
        </div>

        <!-- HTML Code Section -->
        <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                </svg>
                Codice HTML Personalizzato
            </h2>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Codice HTML (opzionale)</label>
                <textarea name="html_code" rows="4"
                    class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red font-mono text-sm">{{ $ad->html_code }}</textarea>
            </div>
        </div>

        <!-- Schedule Section -->
        <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Programmazione
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Data Inizio</label>
                    <input type="datetime-local" name="start_date" value="{{ $ad->start_date ? $ad->start_date->format('Y-m-d\TH:i') : '' }}"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Data Fine</label>
                    <input type="datetime-local" name="end_date" value="{{ $ad->end_date ? $ad->end_date->format('Y-m-d\TH:i') : '' }}"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('admin.ads.index') }}"
                class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded-lg transition-colors">
                Annulla
            </a>
            <button type="submit"
                class="px-8 py-3 bg-netflix-red hover:bg-netflix-red-hover text-white font-bold rounded-lg transition-colors">
                Aggiorna Pubblicità
            </button>
        </div>
    </form>

    <script>
        document.getElementById('adType').addEventListener('change', function() {
            const videoUrlField = document.getElementById('videoUrlField');
            const videoSection = document.getElementById('videoSection');
            
            if (this.value === 'video_preroll' || this.value === 'video_midroll') {
                videoUrlField.classList.remove('hidden');
                videoSection.classList.remove('hidden');
            } else {
                videoUrlField.classList.add('hidden');
                videoSection.classList.add('hidden');
            }
        });
    </script>
</x-admin>
