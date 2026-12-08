<x-guest>
    <!-- Register Form -->
    <div class="bg-netflix-dark/90 backdrop-blur-sm p-8 rounded-md shadow-2xl border border-gray-800/50">
        <h1 class="text-3xl font-bold text-white mb-2">Crea un account</h1>
        <p class="text-gray-400 mb-8">Inizia a guardare subito i migliori film e serie TV.</p>
        
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nome</label>
                <input 
                    id="name" 
                    name="name" 
                    type="text" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus 
                    autocomplete="name"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded text-white placeholder-gray-500 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors @error('name') border-red-500 @enderror"
                    placeholder="Nome"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    value="{{ old('email') }}" 
                    required 
                    autocomplete="username"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded text-white placeholder-gray-500 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors @error('email') border-red-500 @enderror"
                    placeholder="Email"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Aggiungi una password</label>
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    required 
                    autocomplete="new-password"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded text-white placeholder-gray-500 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors @error('password') border-red-500 @enderror"
                    placeholder="Password"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">Conferma password</label>
                <input 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    required 
                    autocomplete="new-password"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded text-white placeholder-gray-500 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors @error('password_confirmation') border-red-500 @enderror"
                    placeholder="Conferma password"
                >
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full bg-netflix-red hover:bg-netflix-red-hover text-white font-bold py-3 px-4 rounded transition-colors duration-200"
            >
                Registrati
            </button>
        </form>

        <p class="mt-4 text-xs text-gray-500">
            Cliccando su Registrati, accetti i nostri 
            <a href="#" class="text-blue-400 hover:underline">Termini di utilizzo</a> e 
            <a href="#" class="text-blue-400 hover:underline">Informativa sulla privacy</a>.
        </p>

        <!-- Divider -->
        <div class="my-6 flex items-center">
            <div class="flex-grow border-t border-gray-700"></div>
            <span class="flex-shrink-0 mx-4 text-gray-500 text-sm">Oppure</span>
            <div class="flex-grow border-t border-gray-700"></div>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-gray-400 text-sm">
                Hai già un account? 
                <a href="{{ route('login') }}" class="text-white hover:underline font-medium">
                    Accedi ora
                </a>
            </p>
        </div>
    </div>
</x-guest>
