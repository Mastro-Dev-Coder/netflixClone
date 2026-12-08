<x-guest>
    <!-- Login Form -->
    <div class="bg-netflix-dark/90 backdrop-blur-sm p-8 rounded-md shadow-2xl border border-gray-800/50">
        <h1 class="text-3xl font-bold text-white mb-8">Accedi</h1>
        
        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-900/50 border border-green-700 rounded text-green-400 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email o numero di telefono</label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
                    autocomplete="username"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded text-white placeholder-gray-500 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors @error('email') border-red-500 @enderror"
                    placeholder="Email o numero di telefono"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    required 
                    autocomplete="current-password"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded text-white placeholder-gray-500 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors @error('password') border-red-500 @enderror"
                    placeholder="Password"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full bg-netflix-red hover:bg-netflix-red-hover text-white font-bold py-3 px-4 rounded transition-colors duration-200"
            >
                Accedi
            </button>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-sm">
                <label for="remember_me" class="flex items-center text-gray-400 cursor-pointer">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        name="remember" 
                        class="w-4 h-4 rounded border-gray-600 bg-gray-700 text-red-600 focus:ring-red-500 focus:ring-offset-gray-900"
                    >
                    <span class="ml-2">Ricordami</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-gray-300 hover:underline">
                        Hai dimenticato la password?
                    </a>
                @endif
            </div>
        </form>

        <!-- Divider -->
        <div class="my-6 flex items-center">
            <div class="flex-grow border-t border-gray-700"></div>
            <span class="flex-shrink-0 mx-4 text-gray-500 text-sm">Oppure</span>
            <div class="flex-grow border-t border-gray-700"></div>
        </div>

        <!-- Register Link -->
        <div class="text-center">
            <p class="text-gray-400 text-sm">
                Prima volta su Netflix? 
                <a href="{{ route('register') }}" class="text-white hover:underline font-medium">
                    Registrati ora
                </a>
            </p>
        </div>

        <p class="mt-6 text-xs text-gray-500">
            Questa pagina è protetta da Google reCAPTCHA.
            <a href="#" class="text-blue-400 hover:underline">Ulteriori informazioni</a>
        </p>
    </div>
</x-guest>
