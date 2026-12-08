<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Utenti</h1>
                <p class="text-gray-400 mt-1">Gestisci gli utenti della piattaforma</p>
            </div>
            <a href="{{ route('admin.users.create') }}"
                class="px-4 py-2 bg-netflix-red hover:bg-netflix-red-hover text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuovo Utente
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-4 mb-6">
        <form method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cerca per nome o email..."
                    class="w-full px-4 py-2 bg-black/40 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red">
            </div>
            <select name="is_admin"
                class="px-4 py-2 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                <option value="">Tutti</option>
                <option value="1" {{ request('is_admin') == '1' ? 'selected' : '' }}>Admin</option>
                <option value="0" {{ request('is_admin') == '0' ? 'selected' : '' }}>Utenti</option>
            </select>
            <button type="submit"
                class="px-6 py-2 bg-netflix-red hover:bg-netflix-red-hover text-white font-semibold rounded-xl transition-colors">
                Filtra
            </button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-black/40">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Utente</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Abbonamento</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Stato</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Data Registrazione</th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-netflix-red/20 flex items-center justify-center">
                                    <span class="text-netflix-red font-bold">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-400">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->subscription)
                            <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs rounded-full">
                                {{ $user->subscription->name }}
                            </span>
                            @else
                            <span class="px-2 py-1 bg-gray-500/20 text-gray-400 text-xs rounded-full">Gratuito</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($user->is_admin)
                            <span class="px-2 py-1 bg-netflix-red/20 text-netflix-red text-xs rounded-full">Admin</span>
                            @else
                            <span class="px-2 py-1 bg-gray-500/20 text-gray-400 text-xs rounded-full">Utente</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-400">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                    class="p-2 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-500/10 rounded-lg transition-colors"
                                        onclick="return confirm('Sei sicuro di voler eliminare questo utente?')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-700/50">
            {{ $users->links() }}
        </div>
    </div>
</x-admin>
