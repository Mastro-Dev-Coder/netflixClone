<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Piani Abbonamento</h1>
                <p class="text-gray-400 mt-1">Gestisci i piani di abbonamento</p>
            </div>
            <a href="{{ route('admin.subscriptions.create') }}"
                class="px-4 py-2 bg-netflix-red hover:bg-netflix-red-hover text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuovo Piano
            </a>
        </div>
    </div>

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($subscriptions as $subscription)
        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 overflow-hidden hover:border-netflix-red/50 transition-colors">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ $subscription->name }}</h3>
                        @if($subscription->is_featured)
                        <span class="inline-block mt-1 px-2 py-0.5 bg-yellow-500/20 text-yellow-400 text-xs rounded">In Evidenza</span>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-netflix-red">€{{ number_format($subscription->price, 2) }}</div>
                        <div class="text-sm text-gray-400">/{{ $subscription->billing_cycle }}</div>
                    </div>
                </div>
                
                <p class="text-gray-400 text-sm mb-4">{{ $subscription->description }}</p>
                
                @if($subscription->features)
                <ul class="space-y-2 mb-4">
                    @foreach($subscription->features as $feature)
                    <li class="flex items-center text-sm text-gray-300">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                @endif

                <div class="flex items-center justify-between pt-4 border-t border-gray-700/50">
                    <span class="text-sm {{ $subscription->is_active ? 'text-green-400' : 'text-gray-500' }}">
                        {{ $subscription->is_active ? 'Attivo' : 'Disattivato' }}
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.subscriptions.edit', $subscription->id) }}"
                            class="p-2 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <form action="{{ route('admin.subscriptions.destroy', $subscription->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-500/10 rounded-lg transition-colors"
                                onclick="return confirm('Sei sicuro di voler eliminare questo piano?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</x-admin>
