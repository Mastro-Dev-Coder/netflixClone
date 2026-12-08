<x-layout>
    <!-- Hero Section -->
    <div class="relative h-[50vh] w-full overflow-hidden">
        @if ($featured)
            <div class="absolute inset-0">
                <img src="{{ $featured->thumbnail }}" class="w-full h-full object-cover" alt="{{ $featured->title }}">
                <div class="absolute inset-0 bg-gradient-to-r from-[#141414] via-[#141414]/60 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-[#141414]/30 via-transparent to-[#141414]"></div>
            </div>
            <div class="absolute bottom-0 left-0 w-full max-w-2xl px-4 md:px-16 pb-24">
                <span
                    class="bg-netflix-red text-white text-xs font-bold px-2 py-0.5 rounded mb-3 inline-block">TRENDING</span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4">{{ $featured->title }}</h1>
                <p class="text-sm md:text-base text-gray-300 mb-8 max-w-xl line-clamp-2">{{ $featured->description }}
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('watch', $featured->slug) }}"
                        class="bg-white text-black hover:bg-white/90 px-8 py-3 rounded font-bold flex items-center">
                        <svg class="h-6 w-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                clip-rule="evenodd" />
                        </svg>
                        Riproduci
                    </a>
                    <button
                        class="bg-gray-500/50 hover:bg-gray-500/70 text-white px-8 py-3 rounded font-bold flex items-center">
                        <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Altre info
                    </button>
                </div>
            </div>
        @else
            <div class="absolute inset-0 bg-gradient-to-r from-[#141414] via-[#141414]/60 to-transparent"></div>
            <div class="absolute bottom-0 left-0 w-full max-w-2xl px-4 md:px-16 pb-24">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4">Nuovi e Popolari</h1>
                <p class="text-gray-400">I contenuti più popolari del momento</p>
            </div>
        @endif
    </div>

    <!-- Trending Content -->
    <div class="relative -mt-24 z-10 pb-20">
        <div class="space-y-16">
            <!-- All Movies and Series -->
            <div class="category-row group">
                <div class="flex items-center justify-between px-4 md:px-16 mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-white">Tutti i contenuti</h2>
                </div>
                <div class="flex space-x-3 overflow-x-auto px-4 md:px-16 py-2">
                    @forelse($categories as $category)
                        @foreach ($category->movies as $movie)
                            <div
                                class="movie-card flex-none w-48 md:w-56 lg:w-64 aspect-video relative rounded-md overflow-hidden cursor-pointer group flex-shrink-0">
                                <img src="{{ $movie->thumbnail }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ $movie->title }}">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                                    <div class="absolute bottom-0 left-0 right-0 p-4">
                                        <h3 class="font-bold text-sm text-white truncate mb-3">{{ $movie->title }}</h3>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('watch', $movie->slug) }}"
                                                class="bg-white text-black p-2 rounded-full hover:bg-netflix-red hover:text-white">
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </a>
                                            <button
                                                class="bg-gray-600 text-white p-2 rounded-full hover:bg-white hover:text-black">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                            <button
                                                class="bg-gray-600 text-white p-2 rounded-full hover:bg-white hover:text-black ml-auto">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="flex items-center space-x-2 text-xs mt-2">
                                            <span class="text-green-500 font-bold">98%</span>
                                            <span class="text-gray-400">Compatibile</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layout>
