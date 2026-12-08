<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-white">
            Elimina Account
        </h2>
        <p class="mt-2 text-sm text-gray-400">
            Una volta eliminato il tuo account, tutte le sue risorse e dati saranno eliminati definitivamente. Prima di eliminare il tuo account, scarica tutti i dati o le informazioni che desideri conservare.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded-lg transition-colors"
    >
        Elimina Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-netflix-dark">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-white">
                Sei sicuro di voler eliminare il tuo account?
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Una volta eliminato il tuo account, tutte le sue risorse e dati saranno eliminati definitivamente. Per favore, inserisci la tua password per confermare che desideri eliminare definitivamente il tuo account.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-4 py-3 bg-netflix-gray-dark border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red focus:ring-1 focus:ring-netflix-red"
                    placeholder="Password"
                >
                @error('password', 'userDeletion')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end gap-4">
                <button type="button" x-on:click="$dispatch('close')" 
                        class="bg-gray-700 hover:bg-gray-600 text-white font-bold px-6 py-2 rounded-lg transition-colors">
                    Annulla
                </button>

                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded-lg transition-colors">
                    Elimina Account
                </button>
            </div>
        </form>
    </x-modal>
</section>
