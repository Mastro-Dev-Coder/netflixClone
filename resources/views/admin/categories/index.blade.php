<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Gestione Categorie</h1>
            <p class="text-gray-400 mt-1">Organizza i tuoi contenuti per categoria</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add Category Form -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl border border-gray-700 p-8 h-fit">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-netflix-red" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nuova Categoria
            </h2>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nome Categoria</label>
                    <input type="text" name="name"
                        class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red transition-colors"
                        placeholder="Esempio: Fantascienza" required>
                </div>
                <button type="submit"
                    class="w-full py-3 rounded-lg bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Aggiungi Categoria
                </button>
            </form>
        </div>

        <!-- Categories List -->
        <div
            class="lg:col-span-2 bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl border border-gray-700 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black/30 border-b border-gray-700">
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider">Nome</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider">Slug</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider text-right">
                            Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr class="border-b border-gray-700/50 hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 font-medium text-white flex items-center">
                                <span class="w-2 h-2 bg-netflix-red rounded-full mr-3"></span>
                                {{ $category->name }}
                            </td>
                            <td class="px-6 py-4 text-gray-400 font-mono text-sm">{{ $category->slug }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-400 hover:text-red-300 font-semibold text-sm px-3 py-1.5 rounded-lg hover:bg-red-500/20 transition-colors"
                                        onclick="return confirm('Sei sicuro? Tutti i film in questa categoria verranno eliminati.')">
                                        Elimina
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="p-6 border-t border-gray-700">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-admin>
