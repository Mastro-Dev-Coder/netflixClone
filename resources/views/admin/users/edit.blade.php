<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Modifica Utente</h1>
                <p class="text-gray-400 mt-1">Modifica le informazioni dell'utente</p>
            </div>
            <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Annulla
            </a>
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Informazioni Utente</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Nome</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20"
                        placeholder="Nome utente">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20"
                        placeholder="email@esempio.it">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Nuova Password (lascia vuoto per mantenere)</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20"
                        placeholder="Nuova password">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Conferma Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20"
                        placeholder="Conferma password">
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Impostazioni</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Abbonamento</label>
                    <select name="subscription_id"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red focus:ring-2 focus:ring-netflix-red/20">
                        <option value="" class="bg-gray-800">Nessuno (Gratuito)</option>
                        @foreach($subscriptions as $subscription)
                        <option value="{{ $subscription->id }}" {{ $user->subscription_id == $subscription->id ? 'selected' : '' }} class="bg-gray-800">
                            {{ $subscription->name }} - €{{ number_format($subscription->price, 2) }}/{{ $subscription->billing_cycle }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_admin" {{ $user->is_admin ? 'checked' : '' }} class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-netflix-red">
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-300">Amministratore</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="flex-1 py-4 bg-gradient-to-r from-netflix-red to-red-700 hover:from-netflix-red-hover hover:to-red-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-netflix-red/20 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Salva Modifiche
            </button>
        </div>
    </form>
</x-admin>
