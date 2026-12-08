<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Impostazioni SEO</h1>
            <p class="text-gray-400 mt-1">Ottimizza il tuo sito per i motori di ricerca</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.updateSeo') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Meta Tags
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Meta Description</label>
                        <textarea name="site_description" rows="4"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                            placeholder="Descrizione del sito per i motori di ricerca...">{{ $settings['site_description'] }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">150-160 caratteri consigliati</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Meta Keywords</label>
                        <input type="text" name="site_keywords" value="{{ $settings['site_keywords'] }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                            placeholder="film, serie tv, streaming, entertainment">
                        <p class="text-xs text-gray-500 mt-1">Separate da virgola</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Autore / Editore</label>
                        <input type="text" name="site_author" value="{{ $settings['site_author'] }}"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                            placeholder="Netflix Clone">
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Preview SERP
                </h2>

                <div class="bg-white rounded-lg p-4 text-left">
                    <div class="text-blue-700 text-lg truncate hover:underline cursor-pointer">
                        {{ $settings['site_name'] }}
                    </div>
                    <div class="text-green-700 text-sm truncate">https://netflix-clone.local</div>
                    <div class="text-gray-600 text-sm mt-1 line-clamp-2">
                        {{ $settings['site_description'] ?: 'La tua piattaforma di streaming preferita' }}
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="text-sm font-semibold text-gray-400 mb-3">Consigli SEO</h3>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Usa titoli descrittivi
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Aggiungi meta description uniche
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Usa keywords rilevanti
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Optimizza le immagini
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full py-4 rounded-xl bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors shadow-lg shadow-netflix-red/20">
            Salva Impostazioni SEO
        </button>
    </form>
</x-admin>
