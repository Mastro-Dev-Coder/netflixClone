<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Modifica Piano</h1>
                <p class="text-gray-400 mt-1">Modifica il piano di abbonamento</p>
            </div>
            <a href="{{ route('admin.subscriptions.index') }}"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Annulla
            </a>
        </div>
    </div>

    <form action="{{ route('admin.subscriptions.update', $subscription->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Informazioni Piano</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Nome Piano</label>
                    <input type="text" name="name" value="{{ old('name', $subscription->name) }}" required
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $subscription->slug) }}"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Prezzo (€)</label>
                    <input type="number" name="price" step="0.01" value="{{ old('price', $subscription->price) }}" required
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Ciclo Fatturazione</label>
                    <select name="billing_cycle" class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                        <option value="monthly" {{ $subscription->billing_cycle == 'monthly' ? 'selected' : '' }} class="bg-gray-800">Mensile</option>
                        <option value="yearly" {{ $subscription->billing_cycle == 'yearly' ? 'selected' : '' }} class="bg-gray-800">Annuale</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Durata (giorni)</label>
                    <input type="number" name="duration_days" value="{{ old('duration_days', $subscription->duration_days) }}" required
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Ordine</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $subscription->sort_order) }}"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Descrizione</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">{{ old('description', $subscription->description) }}</textarea>
            </div>
        </div>

        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Funzionalità</h3>
            
            <div id="features-container" class="space-y-2">
                @if($subscription->features)
                @foreach($subscription->features as $feature)
                <div class="flex gap-2">
                    <input type="text" name="features[]" value="{{ $feature }}"
                        class="flex-1 px-4 py-2 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                    <button type="button" onclick="this.parentElement.remove()"
                        class="px-4 py-2 bg-red-500/20 hover:bg-red-500/40 text-red-500 rounded-xl transition-colors">×</button>
                </div>
                @endforeach
                @else
                <div class="flex gap-2">
                    <input type="text" name="features[]"
                        class="flex-1 px-4 py-2 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red">
                    <button type="button" onclick="addFeature()"
                        class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-xl transition-colors">+</button>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Impostazioni</h3>
            
            <div class="flex flex-col gap-4">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $subscription->is_active ? 'checked' : '' }} class="sr-only peer">
                    <div class="relative w-11 h-6 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-netflix-red"></div>
                    <span class="ml-3 text-sm font-medium text-gray-300">Piano Attivo</span>
                </label>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ $subscription->is_featured ? 'checked' : '' }} class="sr-only peer">
                    <div class="relative w-11 h-6 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-netflix-red"></div>
                    <span class="ml-3 text-sm font-medium text-gray-300">In Evidenza</span>
                </label>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="flex-1 py-4 bg-gradient-to-r from-netflix-red to-red-700 hover:from-netflix-red-hover hover:to-red-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-netflix-red/20">
                Salva Modifiche
            </button>
        </div>
    </form>

    <script>
        function addFeature() {
            const container = document.getElementById('features-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2';
            div.innerHTML = `
                <input type="text" name="features[]" class="flex- py-2 bg1 px-4-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red">
                <button type="button" onclick="this.parentElement.remove()" class="px-4 py-2 bg-red-500/20 hover:bg-red-500/40 text-red-500 rounded-xl transition-colors">×</button>
            `;
            container.appendChild(div);
        }
    </script>
</x-admin>
