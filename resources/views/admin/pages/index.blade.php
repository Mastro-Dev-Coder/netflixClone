<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Pagine</h1>
                <p class="text-gray-400 mt-1">Gestisci le pagine del sito</p>
            </div>
            <a href="{{ route('admin.pages.create') }}"
                class="px-4 py-2 bg-netflix-red hover:bg-netflix-red-hover text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuova Pagina
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-4 mb-6">
        <form method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cerca per titolo..."
                    class="w-full px-4 py-2 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red">
            </div>
            <select name="type"
                class="px-4 py-2 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                <option value="">Tutti i tipi</option>
                <option value="page" {{ request('type') == 'page' ? 'selected' : '' }}>Pagina</option>
                <option value="legal" {{ request('type') == 'legal' ? 'selected' : '' }}>Legale</option>
                <option value="about" {{ request('type') == 'about' ? 'selected' : '' }}>Chi Siamo</option>
                <option value="contact" {{ request('type') == 'contact' ? 'selected' : '' }}>Contatti</option>
            </select>
            <button type="submit" class="px-6 py-2 bg-netflix-red hover:bg-netflix-red-hover text-white font-semibold rounded-xl transition-colors">
                Filtra
            </button>
        </form>
    </div>

    <!-- Pages Table -->
    <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-black/40">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase">Titolo</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase">Tipo</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase">Stato</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase">Footer</th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-400 uppercase">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    @foreach($pages as $page)
                    <tr class="hover:bg-gray-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-white">{{ $page->title }}</div>
                            <div class="text-sm text-gray-500">/{{ $page->slug }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @switch($page->type)
                            @case('page')
                            <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs rounded-full">Pagina</span>
                            @break
                            @case('legal')
                            <span class="px-2 py-1 bg-purple-500/20 text-purple-400 text-xs rounded-full">Legale</span>
                            @break
                            @case('about')
                            <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs rounded-full">Chi Siamo</span>
                            @break
                            @case('contact')
                            <span class="px-2 py-1 bg-yellow-500/20 text-yellow-400 text-xs rounded-full">Contatti</span>
                            @break
                            @endswitch
                        </td>
                        <td class="px-6 py-4">
                            @if($page->is_published)
                            <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs rounded-full">Pubblicata</span>
                            @else
                            <span class="px-2 py-1 bg-gray-500/20 text-gray-400 text-xs rounded-full">Bozza</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($page->show_in_footer)
                            <span class="text-green-400">✓</span>
                            @else
                            <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.pages.edit', $page->id) }}"
                                    class="p-2 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-500/10 rounded-lg transition-colors"
                                        onclick="return confirm('Sei sicuro?')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-700/50">
            {{ $pages->links() }}
        </div>
    </div>
</x-admin>
