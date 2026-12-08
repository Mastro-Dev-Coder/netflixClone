<x-admin>
    <section class="space-y-5">
        <header class="admin-shell p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-black">Gestione Film</h1>
                <p class="text-muted mt-2">Organizza catalogo, importazione e pubblicazione contenuti.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.movies.importView') }}" class="rounded-xl border border-white/20 px-4 py-2 text-sm hover:bg-white/10">Importa</a>
                <a href="{{ route('admin.movies.export', ['format' => 'xlsx']) }}" class="rounded-xl border border-white/20 px-4 py-2 text-sm hover:bg-white/10">Esporta XLSX</a>
                <a href="{{ route('admin.movies.create') }}" class="btn-primary text-sm">Nuovo film</a>
            </div>
        </header>

        <section class="admin-shell overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white/5 text-gray-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Film</th>
                            <th class="px-4 py-3 text-left">Categoria</th>
                            <th class="px-4 py-3 text-left">Stato</th>
                            <th class="px-4 py-3 text-right">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movies as $movie)
                            <tr class="border-t border-white/10">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3 min-w-[240px]">
                                        <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}" class="w-14 h-20 object-cover rounded-md">
                                        <div>
                                            <p class="font-semibold">{{ $movie->title }}</p>
                                            <p class="text-xs text-gray-400">{{ $movie->year ?? '----' }} • {{ $movie->duration ? $movie->duration . ' min' : 'n.d.' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-300">{{ $movie->category->name ?? 'Senza categoria' }}</td>
                                <td class="px-4 py-3">
                                    @if ($movie->is_featured)
                                        <span class="text-xs rounded-full border border-red-400/40 bg-red-400/10 px-2 py-1">In evidenza</span>
                                    @else
                                        <span class="text-xs rounded-full border border-white/20 px-2 py-1 text-gray-300">Standard</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.movies.edit', $movie) }}" class="rounded-lg border border-white/20 px-3 py-1.5 hover:bg-white/10">Modifica</a>
                                        <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Eliminare questo film?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-red-400/40 bg-red-500/10 px-3 py-1.5 text-red-300 hover:bg-red-500/20">Elimina</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Nessun film presente nel catalogo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/10 p-4">
                {{ $movies->links() }}
            </div>
        </section>
    </section>
</x-admin>
