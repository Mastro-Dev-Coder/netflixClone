<section>
    <header>
        <h2 class="text-xl font-bold text-white">
            Aggiorna Password
        </h2>
        <p class="mt-2 text-sm text-gray-400">
            Assicurati che il tuo account usi una password lunga e casuale per rimanere al sicuro.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-medium text-gray-300 mb-1">Password
                Attuale</label>
            <input id="update_password_current_password" name="current_password" type="password"
                class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red"
                autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-medium text-gray-300 mb-1">Nuova
                Password</label>
            <input id="update_password_password" name="password" type="password"
                class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red"
                autocomplete="new-password">
            @error('password', 'updatePassword')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation"
                class="block text-sm font-medium text-gray-300 mb-1">Conferma Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red"
                autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="bg-netflix-red hover:bg-netflix-red-hover text-white font-bold px-6 py-2 rounded-lg transition-colors">
                Salva
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-500">
                    Salvato!
                </p>
            @endif
        </div>
    </form>
</section>
