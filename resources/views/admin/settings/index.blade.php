<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Impostazioni</h1>
            <p class="text-gray-400 mt-1">Configura le impostazioni del sito</p>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- General Settings -->
        <div class="lg:col-span-2">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Impostazioni Generali
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Nome del Sito</label>
                            <input type="text" name="site_name" value="{{ $settings['site_name'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Descrizione del Sito</label>
                            <textarea name="site_description" rows="3"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors">{{ $settings['site_description'] }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Parole Chiave SEO
                                (keywords)</label>
                            <input type="text" name="site_keywords" value="{{ $settings['site_keywords'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="film, serie tv, streaming...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Autore del Sito</label>
                            <input type="text" name="site_author" value="{{ $settings['site_author'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors">
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        Contatti & Email
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email di Contatto</label>
                            <input type="email" name="contact_email" value="{{ $settings['contact_email'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors">
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                        SEO
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Meta Description</label>
                            <textarea name="site_description" rows="3"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="Descrizione per i motori di ricerca...">{{ $settings['site_description'] }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Meta Keywords</label>
                            <input type="text" name="site_keywords" value="{{ $settings['site_keywords'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="streaming, film, serie tv...">
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-4 rounded-xl bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors shadow-lg shadow-netflix-red/20">
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Salva Impostazioni
                </button>
            </form>
        </div>

        <!-- Social Settings -->
        <div>
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                        </path>
                    </svg>
                    Social Media
                </h2>

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Facebook URL</label>
                            <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="https://facebook.com/...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Twitter/X URL</label>
                            <input type="url" name="twitter_url" value="{{ $settings['twitter_url'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="https://twitter.com/...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Instagram URL</label>
                            <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="https://instagram.com/...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">YouTube URL</label>
                            <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                                placeholder="https://youtube.com/...">
                        </div>

                        <button type="submit"
                            class="w-full py-3 rounded-lg bg-gray-800 hover:bg-gray-700 text-white font-semibold transition-colors">
                            Salva Social
                        </button>
                    </div>
                </form>
            </div>

            <!-- System Info -->
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mt-6">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z">
                        </path>
                    </svg>
                    Info Sistema
                </h2>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Versione App</span>
                        <span class="text-white font-medium">1.0.0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Versione PHP</span>
                        <span class="text-white font-medium">8.2+</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Database</span>
                        <span class="text-white font-medium">SQLite</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Film Totali</span>
                        <span class="text-white font-medium">{{ \App\Models\Movie::count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Utenti Totali</span>
                        <span class="text-white font-medium">{{ \App\Models\User::count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin>
