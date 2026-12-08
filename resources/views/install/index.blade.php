<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Installazione - Netflix Clone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { 
            background-color: #141414; 
            color: white; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .step-item { padding: 0.5rem 1rem; }
        .step-item.active { background-color: #e50914; }
        .step-item.completed { background-color: #46d369; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-4xl p-8 bg-black bg-opacity-90 rounded-lg shadow-2xl border border-gray-800">
        
        <!-- Progress Steps -->
        <div class="flex justify-between mb-8 border-b border-gray-700 pb-4">
            @foreach($steps as $key => $label)
                <div class="step-item {{ $currentStep === $key ? 'bg-red-600' : '' }} rounded font-bold text-sm">
                    {{ $label }}
                </div>
            @endforeach
        </div>

        <!-- Step Content -->
        @if($currentStep === 'requirements')
            <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Requisiti di Sistema</h1>
            <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm">
                <table class="w-full">
                    @foreach($requirements as $req)
                    <tr class="border-b border-gray-800">
                        <td class="py-3 px-4 font-semibold text-gray-300">{{ $req['label'] }}</td>
                        <td class="py-3 px-4 text-right">
                            @if($req['ok'])
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">OK</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">ERRORE</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <form action="{{ route('installer.postStep') }}" method="POST">
                @csrf
                <input type="hidden" name="step" value="requirements">
                <div class="flex justify-end">
                    <button type="submit" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition">Continua</button>
                </div>
            </form>

        @elseif($currentStep === 'license')
            <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Licenza</h1>
            <div class="bg-gray-900 p-6 rounded mb-6 h-64 overflow-y-auto text-gray-400 text-sm">
                <p class="mb-4">Benvenuto nell'installer di Netflix Clone SaaS.</p>
                <p class="mb-4">Questo software è fornito "così com'è", senza garanzie di alcun tipo.</p>
                <p>Utilizzandolo, accetti di non violare i diritti di proprietà intellettuale.</p>
            </div>
            <form action="{{ route('installer.postStep') }}" method="POST">
                @csrf
                <input type="hidden" name="step" value="license">
                <div class="flex justify-end">
                    <button type="submit" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition">Accetto e Continua</button>
                </div>
            </form>

        @elseif($currentStep === 'database')
            <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Configurazione Database MySQL</h1>
            <form action="{{ route('installer.postStep') }}" method="POST" id="dbForm">
                @csrf
                <input type="hidden" name="step" value="database">
                <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Host</label>
                            <input type="text" name="host" value="{{ old('host', $stepData['database']['host'] ?? '127.0.0.1') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Porta</label>
                            <input type="number" name="port" value="{{ old('port', $stepData['database']['port'] ?? 3306) }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Nome Database</label>
                        <input type="text" name="database" value="{{ old('database', $stepData['database']['database'] ?? 'netflix') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username', $stepData['database']['username'] ?? 'root') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Password</label>
                        <input type="password" name="password" value="{{ old('password', $stepData['database']['password'] ?? '') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600">
                    </div>
                    <div id="db_test_result" class="hidden mb-4 p-4 rounded-lg font-bold text-center"></div>
                    <div class="flex gap-4">
                        <button type="button" onclick="testConnection()" class="flex-1 py-3 rounded-lg bg-gray-700 text-white font-bold hover:bg-gray-600 transition">Test Connessione</button>
                        <button type="submit" class="flex-1 py-3 rounded-lg bg-red-600 text-white font-bold hover:bg-red-700 transition">Salva e Continua</button>
                    </div>
                </div>
            </form>

        @elseif($currentStep === 'admin')
            <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Account Amministratore</h1>
            <form action="{{ route('installer.postStep') }}" method="POST">
                @csrf
                <input type="hidden" name="step" value="admin">
                <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm">
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Nome Admin</label>
                        <input type="text" name="name" value="{{ old('name', $stepData['admin']['name'] ?? '') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Email Admin</label>
                        <input type="email" name="email" value="{{ old('email', $stepData['admin']['email'] ?? '') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Password Admin</label>
                        <input type="password" name="password" value="{{ old('password', $stepData['admin']['password'] ?? '') }}" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-red-600" required minlength="8">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition">Continua</button>
                    </div>
                </div>
            </form>

        @elseif($currentStep === 'install')
            <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Installazione</h1>
            <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm text-center">
                <p class="mb-4">Sei pronto per completare l'installazione.</p>
                <p>Clicca il pulsante sottostante per iniziare l'installazione.</p>
                <div id="install_result" class="hidden mt-4 p-4 rounded-lg font-bold text-center"></div>
                <button type="button" onclick="runInstall()" class="mt-4 bg-green-600 px-8 py-3 rounded font-bold hover:bg-green-700 transition">Installa Ora</button>
            </div>
        @endif
    </div>

    <script>
        async function testConnection() {
            const form = document.getElementById('dbForm');
            const formData = new FormData(form);
            const resultDiv = document.getElementById('db_test_result');
            
            resultDiv.classList.remove('hidden', 'bg-green-100', 'text-green-700', 'bg-red-100', 'text-red-700');
            resultDiv.innerText = 'Test in corso...';
            
            try {
                const response = await fetch('{{ route('installer.testDb') }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        host: formData.get('host'),
                        port: formData.get('port'),
                        database: formData.get('database'),
                        username: formData.get('username'),
                        password: formData.get('password')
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

        async function runInstall() {
            const resultDiv = document.getElementById('install_result');
            resultDiv.classList.remove('hidden', 'bg-green-100', 'text-green-700', 'bg-red-100', 'text-red-700');
            resultDiv.innerText = 'Installazione in corso...';
            
            try {
                const response = await fetch('{{ route('installer.install') }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    resultDiv.classList.add('bg-green-100', 'text-green-700');
                    resultDiv.innerText = data.message;
                    setTimeout(() => {
                        window.location.href = '{{ route('installer.complete') }}';
                    }, 2000);
                } else {
                    resultDiv.classList.add('bg-red-100', 'text-red-700');
                    resultDiv.innerText = data.message;
                }
            } catch (error) {
                resultDiv.classList.add('bg-red-100', 'text-red-700');
                resultDiv.innerText = 'Errore durante l\'installazione.';
            }
        }
    </script>
</body>
</html>
