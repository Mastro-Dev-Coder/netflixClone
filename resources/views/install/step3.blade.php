<x-layout-installer>
    <div class="flex justify-between mb-8">
        <span class="text-gray-500">Step 1: Termini</span>
        <span class="text-gray-500">Step 2: Requisiti</span>
        <span class="text-red-600 font-bold">Step 3: Database</span>
        <span class="text-gray-500">Step 4: Admin</span>
    </div>
    <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Configurazione Database MySQL</h1>
    <form method="POST" action="{{ route('install.step3.post') }}">
        @csrf
        <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm">
            <p class="mb-4">Inserisci le credenziali per connetterti al database MySQL. Assicurati che il database sia già creato e configurato nel file .env.</p>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Host</label>
                    <input type="text" name="db_host" id="db_host" value="{{ old('db_host', '127.0.0.1') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600 focus:border-transparent text-gray-300" placeholder="127.0.0.1" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Porta</label>
                    <input type="text" name="db_port" id="db_port" value="{{ old('db_port', '3306') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600 focus:border-transparent text-gray-300" placeholder="3306" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-300 mb-2">Nome Database</label>
                <input type="text" name="db_database" id="db_database" value="{{ old('db_database', 'netflix_clone') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600 focus:border-transparent text-gray-300" placeholder="netflix_clone" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-300 mb-2">Username</label>
                <input type="text" name="db_username" id="db_username" value="{{ old('db_username', 'root') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600 focus:border-transparent text-gray-300" placeholder="root" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-300 mb-2">Password</label>
                <input type="password" name="db_password" id="db_password" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600 focus:border-transparent text-gray-300" placeholder="Lascia vuoto se non hai una password">
            </div>
            <div id="db_test_result" class="hidden mb-4 p-4 rounded-lg font-bold text-center"></div>
            <div class="flex gap-4">
                <button type="button" onclick="testConnection()" class="flex-1 py-3 rounded-lg bg-gray-700 text-white font-bold hover:bg-gray-600 transition mb-6 shadow-lg">Test Connessione</button>
                <button type="submit" class="flex-1 py-3 rounded-lg bg-red-600 text-white font-bold hover:bg-red-700 transition mb-6 shadow-lg">Salva e Continua</button>
            </div>
        </div>
    </form>
    <div class="flex justify-between">
        <a href="{{ route('install.step2') }}" class="text-gray-500 hover:text-gray-300 transition font-bold py-3 px-8">Indietro</a>
    </div>

    <script>
        async function testConnection() {
            const dbHost = document.getElementById('db_host').value;
            const dbPort = document.getElementById('db_port').value;
            const dbDatabase = document.getElementById('db_database').value;
            const dbUsername = document.getElementById('db_username').value;
            const dbPassword = document.getElementById('db_password').value;
            const resultDiv = document.getElementById('db_test_result');
            resultDiv.classList.remove('hidden', 'bg-green-100', 'text-green-700', 'bg-red-100', 'text-red-700');
            resultDiv.innerText = 'Test in corso...';
            
            try {
                const response = await fetch('{{ route('install.testDb') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ 
                        db_host: dbHost,
                        db_port: dbPort,
                        db_database: dbDatabase,
                        db_username: dbUsername,
                        db_password: dbPassword
                    })
                });
                const data = await response.json();
                if (data.success) {
                    resultDiv.classList.add('bg-green-100', 'text-green-700');
                    resultDiv.innerText = data.message;
                } else {
                    resultDiv.classList.add('bg-red-100', 'text-red-700');
                    resultDiv.innerText = data.message;
                }
            } catch (error) {
                resultDiv.classList.add('bg-red-100', 'text-red-700');
                resultDiv.innerText = 'Errore durante il test.';
            }
        }
    </script>
</x-layout-installer>
