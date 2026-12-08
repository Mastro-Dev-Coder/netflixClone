<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Modifica Film</h1>
            <p class="text-gray-400 mt-1">Aggiorna i dettagli del film</p>
        </div>
        <a href="{{ route('admin.movies.index') }}"
            class="text-gray-400 hover:text-white transition font-semibold flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Annulla
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Edit Form -->
        <div class="lg:col-span-2">
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-8">
                <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Titolo del Film</label>
                        <input type="text" name="title" value="{{ $movie->title }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                            placeholder="Esempio: Stranger Things" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Slug (URL)</label>
                        <input type="text" name="slug" value="{{ $movie->slug }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                            placeholder="stranger-things" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Categoria</label>
                        <select name="category_id"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                            required>
                            <option value="" class="bg-gray-800">Seleziona una categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" class="bg-gray-800"
                                    {{ $movie->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Anno</label>
                            <input type="number" name="year" value="{{ $movie->year }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="2024">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Durata (minuti)</label>
                            <input type="number" name="duration" value="{{ $movie->duration }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="120">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">URL Miniatura (Thumbnail)</label>
                        <input type="url" name="thumbnail" value="{{ $movie->thumbnail }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                            placeholder="https://..." required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">URL Video (MP4)</label>
                        <input type="url" name="video_url" value="{{ $movie->video_url }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                            placeholder="https://..." required>
                        <p class="text-xs text-gray-500 mt-2">Esempi di URL video validi:</p>
                        <ul class="text-xs text-gray-500 mt-1 list-disc list-inside">
                            <li>https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4</li>
                            <li>https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4
                            </li>
                            <li>https://www.w3schools.com/html/mov_bbb.mp4</li>
                        </ul>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Descrizione</label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                            placeholder="Scrivi una breve descrizione...">{{ $movie->description }}</textarea>
                    </div>

                    <div class="mb-8 flex items-center">
                        <input type="checkbox" name="is_featured" id="is_featured"
                            {{ $movie->is_featured ? 'checked' : '' }}
                            class="w-5 h-5 bg-black/30 border-gray-700 rounded focus:ring-netflix-red text-netflix-red focus:ring-offset-0">
                        <label for="is_featured"
                            class="ml-3 text-sm font-medium text-gray-300 uppercase tracking-wider">Metti
                            in primo piano (Featured)</label>
                    </div>

                    <button type="submit"
                        class="w-full py-4 rounded-xl bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors shadow-lg shadow-netflix-red/20">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Aggiorna Film
                    </button>
                </form>
            </div>
        </div>

        <!-- Preview Side -->
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 sticky top-8">
                <h3 class="text-lg font-bold text-white mb-4">Anteprima</h3>

                <!-- Movie Card Preview -->
                <div class="relative rounded-lg overflow-hidden mb-4">
                    <img id="preview-thumbnail" src="{{ $movie->thumbnail }}" class="w-full aspect-[2/3] object-cover"
                        alt="Preview">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-2 left-2 right-2">
                        <h4 id="preview-title" class="text-white font-bold text-sm truncate">{{ $movie->title }}</h4>
                    </div>
                </div>

                <!-- Video Preview -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Anteprima Video</label>
                    <video id="preview-video" controls class="w-full rounded-lg" poster="{{ $movie->thumbnail }}">
                        <source src="{{ $movie->video_url }}" type="video/mp4">
                    </video>
                </div>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Categoria:</span>
                        <span id="preview-category" class="text-white">{{ $movie->category->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Anno:</span>
                        <span id="preview-year" class="text-white">{{ $movie->year }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Featured:</span>
                        <span class="{{ $movie->is_featured ? 'text-green-400' : 'text-gray-500' }}">
                            {{ $movie->is_featured ? 'Sì' : 'No' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Live preview updates
        document.querySelector('input[name="title"]').addEventListener('input', function(e) {
            document.getElementById('preview-title').textContent = e.target.value || 'Titolo';
        });

        document.querySelector('input[name="thumbnail"]').addEventListener('input', function(e) {
            document.getElementById('preview-thumbnail').src = e.target.value;
        });

        document.querySelector('input[name="video_url"]').addEventListener('input', function(e) {
            const video = document.getElementById('preview-video');
            video.src = e.target.value;
        });

        document.querySelector('select[name="category_id"]').addEventListener('change', function(e) {
            const select = e.target;
            const text = select.options[select.selectedIndex].text;
            document.getElementById('preview-category').textContent = text || 'N/A';
        });

        document.querySelector('input[name="year"]').addEventListener('input', function(e) {
            document.getElementById('preview-year').textContent = e.target.value || '2024';
        });
    </script>
</x-admin>
