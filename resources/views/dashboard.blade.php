<x-layout>
    <!-- Hero Section -->
    <div class="relative h-80 w-full overflow-hidden">
        <div
            class="absolute inset-0 bg-gradient-to-r from-netflix-black dark:from-netflix-black via-netflix-black/80 dark:via-netflix-black/80 to-transparent">
        </div>
        <div
            class="absolute inset-0 bg-gradient-to-t from-netflix-black dark:from-netflix-black via-transparent to-transparent">
        </div>

        <div class="absolute bottom-0 left-0 w-full px-4 md:px-16 pb-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-2 text-white dark:text-white">Benvenuto,
                {{ Auth::user()->name }}!
            </h1>
            <p class="text-gray-400 dark:text-gray-400">Scopri i migliori film e serie TV.</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="px-4 md:px-16 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Continue Watching -->
            <a href="{{ route('home') }}"
                class="group bg-netflix-dark dark:bg-netflix-dark rounded-lg p-6 border border-gray-800 dark:border-gray-700 hover:border-gray-600 dark:hover:border-gray-500 transition-all duration-300 hover:shadow-lg">
                <div class="flex items-center space-x-4">
                    <div class="bg-netflix-red/20 p-3 rounded-lg group-hover:bg-netflix-red/30 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-netflix-red" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3
                            class="font-semibold text-white dark:text-white group-hover:text-netflix-red transition-colors">
                            Continua a guardare</h3>
                        <p class="text-sm text-gray-400 dark:text-gray-400">Riprendi da dove hai lasciato</p>
                    </div>
                </div>
            </a>

            <!-- My List -->
            <a href="#"
                class="group bg-netflix-dark dark:bg-netflix-dark rounded-lg p-6 border border-gray-800 dark:border-gray-700 hover:border-gray-600 dark:hover:border-gray-500 transition-all duration-300 hover:shadow-lg">
                <div class="flex items-center space-x-4">
                    <div class="bg-purple-500/20 p-3 rounded-lg group-hover:bg-purple-500/30 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3
                            class="font-semibold text-white dark:text-white group-hover:text-purple-500 transition-colors">
                            La mia lista</h3>
                        <p class="text-sm text-gray-400 dark:text-gray-400">I tuoi film e serie preferiti</p>
                    </div>
                </div>
            </a>

            <!-- Popular Now -->
            <a href="{{ route('home') }}"
                class="group bg-netflix-dark dark:bg-netflix-dark rounded-lg p-6 border border-gray-800 dark:border-gray-700 hover:border-gray-600 dark:hover:border-gray-500 transition-all duration-300 hover:shadow-lg">
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-500/20 p-3 rounded-lg group-hover:bg-blue-500/30 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                        </svg>
                    </div>
                    <div>
                        <h3
                            class="font-semibold text-white dark:text-white group-hover:text-blue-500 transition-colors">
                            Popolari</h3>
                        <p class="text-sm text-gray-400 dark:text-gray-400">I più visti del momento</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Account Section -->
        <div
            class="bg-netflix-dark dark:bg-netflix-dark rounded-lg p-8 border border-gray-800 dark:border-gray-700 mb-8">
            <h2 class="text-2xl font-bold text-white dark:text-white mb-6">Impostazioni Account</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Profile -->
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center justify-between p-4 bg-netflix-gray-dark dark:bg-netflix-gray-dark rounded-lg border border-gray-700 dark:border-gray-600 hover:border-gray-500 dark:hover:border-gray-400 transition-colors">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/0/0b/Netflix-avatar.png"
                                class="w-full h-full object-cover" alt="Profile">
                        </div>
                        <div>
                            <h3 class="font-semibold text-white dark:text-white">{{ Auth::user()->name }}</h3>
                            <p class="text-sm text-gray-400 dark:text-gray-400">Profilo utente</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 dark:text-gray-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>

                <!-- Change Password -->
                <a href="{{ route('password.request') }}"
                    class="flex items-center justify-between p-4 bg-netflix-gray-dark dark:bg-netflix-gray-dark rounded-lg border border-gray-700 dark:border-gray-600 hover:border-gray-500 dark:hover:border-gray-400 transition-colors">
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-12 h-12 bg-gray-700 dark:bg-gray-600 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 dark:text-gray-300"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-white dark:text-white">Password</h3>
                            <p class="text-sm text-gray-400 dark:text-gray-400">Modifica la tua password</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 dark:text-gray-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Netflix Benefits -->
        <div class="bg-netflix-black dark:bg-netflix-black rounded-lg p-8 border border-gray-800 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-white dark:text-white mb-6">Perché usare Netflix?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-3xl mb-3">📺</div>
                    <h3 class="text-white dark:text-white font-semibold mb-1">Streaming illimitato</h3>
                    <p class="text-gray-400 dark:text-gray-400 text-sm">Guarda quello che vuoi, quando vuoi.</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl mb-3">⬇️</div>
                    <h3 class="text-white dark:text-white font-semibold mb-1">Download offline</h3>
                    <p class="text-gray-400 dark:text-gray-400 text-sm">Salva i tuoi contenuti preferiti.</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl mb-3">📱</div>
                    <h3 class="text-white dark:text-white font-semibold mb-1">Multi dispositivo</h3>
                    <p class="text-gray-400 dark:text-gray-400 text-sm">Guarda su TV, tablet e smartphone.</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl mb-3">🚫</div>
                    <h3 class="text-white dark:text-white font-semibold mb-1">Nessuna pubblicità</h3>
                    <p class="text-gray-400 dark:text-gray-400 text-sm">Intrattenimento senza interruzioni.</p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
