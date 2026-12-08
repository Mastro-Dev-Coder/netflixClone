<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Esporta Film</h1>
            <p class="text-gray-400 mt-1">Esporta i film in formato CSV, XLSX o XLS</p>
        </div>
        <a href="{{ route('admin.movies.index') }}"
            class="text-gray-400 hover:text-white transition font-semibold flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Torna ai Film
        </a>
    </div>

    <!-- Export Options -->
    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-8">
        <h2 class="text-xl font-bold text-white mb-4">Scegli il formato di esportazione</h2>
        <p class="text-gray-400 mb-6">Seleziona il formato desiderato per scaricare tutti i film:</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- XLSX -->
            <a href="{{ route('admin.movies.export', ['format' => 'xlsx']) }}"
                class="bg-gradient-to-br from-green-600 to-green-700 hover:from-green-500 hover:to-green-600 rounded-xl p-6 text-center transition-all transform hover:scale-105">
                <svg class="w-12 h-12 mx-auto mb-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-white font-bold text-lg">XLSX</h3>
                <p class="text-green-100 text-sm mt-1">Excel 2007+</p>
            </a>

            <!-- XLS -->
            <a href="{{ route('admin.movies.export', ['format' => 'xls']) }}"
                class="bg-gradient-to-br from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 rounded-xl p-6 text-center transition-all transform hover:scale-105">
                <svg class="w-12 h-12 mx-auto mb-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-white font-bold text-lg">XLS</h3>
                <p class="text-blue-100 text-sm mt-1">Excel 97-2003</p>
            </a>

            <!-- CSV -->
            <a href="{{ route('admin.movies.export', ['format' => 'csv']) }}"
                class="bg-gradient-to-br from-gray-600 to-gray-700 hover:from-gray-500 hover:to-gray-600 rounded-xl p-6 text-center transition-all transform hover:scale-105">
                <svg class="w-12 h-12 mx-auto mb-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-white font-bold text-lg">CSV</h3>
                <p class="text-gray-300 text-sm mt-1">Comma Separated</p>
            </a>
        </div>
    </div>

    <!-- Export Info -->
    <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-8 mt-8">
        <h2 class="text-xl font-bold text-white mb-4">Informazioni sull'esportazione</h2>
        <div class="space-y-3 text-gray-400">
            <p>• L'esportazione include tutti i film presenti nel database</p>
            <p>• I dati esportati includono: titolo, slug, categoria, thumbnail, video URL, descrizione, anno, durata, stato featured</p>
            <p>• Il file scaricato può essere modificato e riutilizzato per l'importazione</p>
            <p>• Per importare i dati modificati, usa la funzione di importazione</p>
        </div>
    </div>
</x-admin>
