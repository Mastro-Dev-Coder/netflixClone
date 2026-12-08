<x-layout>
    <div class="py-12 px-4 md:px-16">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Profile Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white">Impostazioni Account</h1>
                <p class="text-gray-400 mt-2">Gestisci le impostazioni del tuo profilo</p>
            </div>

            <!-- Update Profile Information -->
            <div class="bg-netflix-dark rounded-lg p-6 border border-gray-800">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="bg-netflix-dark rounded-lg p-6 border border-gray-800">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="bg-netflix-dark rounded-lg p-6 border border-gray-800">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-layout>
