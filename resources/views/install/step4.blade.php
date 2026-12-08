<x-layout-installer>
    <div class="flex justify-between mb-8">
        <span class="text-gray-500">Step 1: Termini</span>
        <span class="text-gray-500">Step 2: Requisiti</span>
        <span class="text-gray-500">Step 3: Database</span>
        <span class="text-red-600 font-bold">Step 4: Admin</span>
    </div>
    <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Dati Sito & Amministratore</h1>
    <form action="{{ route('install.submit') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <h2 class="text-xl font-bold mb-4 text-gray-300">Impostazioni Sito</h2>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-400 mb-1">Nome del Sito</label>
                    <input type="text" name="site_name" class="w-full p-3 rounded bg-gray-800 border-none focus:ring-2 focus:ring-red-600 text-white" placeholder="MyNetflix" required>
                </div>
            </div>
            <div>
                <h2 class="text-xl font-bold mb-4 text-gray-300">Account Amministratore</h2>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-400 mb-1">Nome Admin</label>
                    <input type="text" name="admin_name" class="w-full p-3 rounded bg-gray-800 border-none focus:ring-2 focus:ring-red-600 text-white" placeholder="Admin" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-400 mb-1">Email Admin</label>
                    <input type="email" name="admin_email" class="w-full p-3 rounded bg-gray-800 border-none focus:ring-2 focus:ring-red-600 text-white" placeholder="admin@example.com" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-400 mb-1">Password Admin</label>
                    <input type="password" name="admin_password" class="w-full p-3 rounded bg-gray-800 border-none focus:ring-2 focus:ring-red-600 text-white" placeholder="••••••••" required>
                </div>
            </div>
        </div>
        <div class="flex justify-between">
            <a href="{{ route('install.step3') }}" class="text-gray-500 hover:text-gray-300 transition font-bold py-3 px-8">Indietro</a>
            <button type="submit" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition shadow-lg">Installa Ora</button>
        </div>
    </form>
</x-layout-installer>
