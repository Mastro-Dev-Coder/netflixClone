<section>
    <header>
        <h2 class="text-xl font-bold text-white">
            Informazioni Profilo
        </h2>
        <p class="mt-2 text-sm text-gray-400">
            Aggiorna le informazioni del tuo profilo e indirizzo email.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nome</label>
            <input id="name" name="name" type="text"
                class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red"
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
            <input id="email" name="email" type="email"
                class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red"
                value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-gray-400">
                        Il tuo indirizzo email non è verificato.
                        <button form="send-verification"
                            class="underline text-sm text-netflix-red hover:text-netflix-red-hover">
                            Clicca qui per reinviare l'email di verifica.
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-green-500">
                            Un nuovo link di verifica è stato inviato al tuo indirizzo email.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="bg-netflix-red hover:bg-netflix-red-hover text-white font-bold px-6 py-2 rounded-lg transition-colors">
                Salva
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-500">
                    Salvato!
                </p>
            @endif
        </div>
    </form>
</section>
