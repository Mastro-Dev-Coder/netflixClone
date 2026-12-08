<x-admin>
    <section class="space-y-6">
        <header class="admin-shell p-6 md:p-8">
            <h1 class="text-3xl md:text-4xl font-black">Dashboard</h1>
            <p class="text-muted mt-2">Panoramica operativa della piattaforma streaming.</p>
        </header>

        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <article class="admin-shell p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Film totali</p>
                <p class="mt-3 text-4xl font-black">{{ $stats['movies'] }}</p>
            </article>
            <article class="admin-shell p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Categorie</p>
                <p class="mt-3 text-4xl font-black">{{ $stats['categories'] }}</p>
            </article>
            <article class="admin-shell p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Utenti</p>
                <p class="mt-3 text-4xl font-black">{{ $stats['users'] }}</p>
            </article>
            <article class="admin-shell p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Stato piattaforma</p>
                <p class="mt-3 text-lg font-bold text-green-300">Online</p>
            </article>
        </div>

        <div class="grid xl:grid-cols-3 gap-4">
            <section class="admin-shell p-5 space-y-3">
                <h2 class="text-xl font-bold">Azioni rapide</h2>
                <a href="{{ route('admin.movies.create') }}" class="block rounded-xl border border-white/10 px-4 py-3 hover:bg-white/5">Aggiungi nuovo film</a>
                <a href="{{ route('admin.categories.create') }}" class="block rounded-xl border border-white/10 px-4 py-3 hover:bg-white/5">Crea categoria</a>
                <a href="{{ route('admin.import.index') }}" class="block rounded-xl border border-white/10 px-4 py-3 hover:bg-white/5">Importa catalogo</a>
            </section>

            <section class="admin-shell p-5 xl:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold">Ultimi film inseriti</h2>
                    <a href="{{ route('admin.movies.index') }}" class="text-sm text-gray-300 hover:text-white">Vai alla gestione</a>
                </div>

                @php
                    $recentMovies = \App\Models\Movie::query()->with('category')->latest()->take(6)->get();
                @endphp

                <div class="space-y-2">
                    @forelse ($recentMovies as $movie)
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $movie->thumbnail }}" alt="{{ $movie->title }}" class="w-10 h-14 rounded-md object-cover">
                                <div class="min-w-0">
                                    <p class="font-semibold truncate">{{ $movie->title }}</p>
                                    <p class="text-xs text-gray-400">{{ $movie->category->name ?? 'Senza categoria' }} • {{ $movie->year ?? '----' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.movies.edit', $movie) }}" class="text-xs rounded-lg border border-white/20 px-2 py-1 hover:bg-white/10">Modifica</a>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Nessun film disponibile.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
</x-admin>
