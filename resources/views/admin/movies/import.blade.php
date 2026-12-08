<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Importa Film</h1>
            <p class="text-gray-400 mt-1">Importa film da file CSV, XLSX o XLS</p>
        </div>
        <a href="{{ route('admin.movies.index') }}"
            class="text-gray-400 hover:text-white transition font-semibold flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Torna ai Film
        </a>
    </div>

    <!-- Instructions -->
    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-8 mb-8">
        <h2 class="text-xl font-bold text-white mb-4">Istruzioni per l'Importazione</h2>
        <p class="text-gray-400 mb-4">Carica un file CSV, XLSX o XLS contenente i film da importare. Il file deve avere le seguenti colonne:</p>
        
        <div class="bg-black/30 rounded-lg p-4 mb-6">
            <h3 class="text-white font-semibold mb-3">Campi supportati (intestazioni):</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400"><span class="text-netflix-red">titolo</span> (obbligatorio) - Titolo del film</p>
                    <p class="text-gray-400"><span class="text-netflix-red">title</span> (obbligatorio) - Titolo in inglese</p>
                    <p class="text-gray-400"><span class="text-gray-500">slug</span> - URL identificativo (opzionale)</p>
                    <p class="text-gray-400"><span class="text-gray-500">categoria</span> / <span class="text-gray-500">category</span> - Nome categoria</p>
                </div>
                <div>
                    <p class="text-gray-400"><span class="text-gray-500">thumbnail</span> / <span class="text-gray-500">miniatura</span> / <span class="text-gray-500">poster</span> - URL immagine</p>
                    <p class="text-gray-400"><span class="text-gray-500">video_url</span> / <span class="text-gray-500">video</span> - URL video MP4</p>
                    <p class="text-gray-400"><span class="text-gray-500">descrizione</span> / <span class="text-gray-500">description</span> - Trama</p>
                    <p class="text-gray-400"><span class="text-gray-500">anno</span> / <span class="text-gray-500">year</span> - Anno di uscita</p>
                    <p class="text-gray-400"><span class="text-gray-500">durata</span> / <span class="text-gray-500">duration</span> - Durata in minuti</p>
                    <p class="text-gray-400"><span class="text-gray-500">featured</span> / <span class="text-gray-500">in_evidenza</span> - "si" o "no"</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.movies.import') }}" method="POST" enctype="multipart/form-data"
            class="border-t border-gray-800 pt-6">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-400 mb-2">Seleziona file (CSV, XLSX, XLS)</label>
                <div class="relative">
                    <input type="file" name="file" id="file" accept=".csv,.xlsx,.xls"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-netflix-red file:text-white hover:file:bg-netflix-red-hover transition-colors"
                        required>
                </div>
                @error('file')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-4 rounded-xl bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors shadow-lg shadow-netflix-red/20 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
                Importa Film
            </button>
        </form>
    </div>

    <!-- Example Download -->
    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-8">
        <h2 class="text-xl font-bold text-white mb-4">Scarica esempio</h2>
        <p class="text-gray-400 mb-4">Scarica un file di esempio per vedere la struttura corretta:</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.movies.export', ['format' => 'csv', 'example' => true]) }}"
                class="bg-gray-800 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Scarica CSV esempio
            </a>
        </div>
    </div>

    <!-- Error Display -->
    @if(session('error'))
        <div class="mt-6 bg-red-500/20 border border-red-500 rounded-lg p-4">
            <p class="text-red-400 font-semibold">Errore:</p>
            <p class="text-red-300 text-sm">{{ session('error') }}</p>
        </div>
    @endif
</x-admin>
