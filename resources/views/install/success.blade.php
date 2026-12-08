<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installazione Completata - Netflix Clone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { 
            background-color: #141414; 
            color: white; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-2xl p-8 bg-black bg-opacity-90 rounded-lg shadow-2xl border border-gray-800 text-center">
        <div class="mb-8">
            <svg class="w-20 h-20 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-4xl font-bold mb-4 text-green-500 uppercase tracking-widest">Installazione Completata!</h1>
        <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm">
            <p class="mb-4">L'installazione del tuo Netflix Clone è stata completata con successo.</p>
            <p class="mb-4">Ora puoi accedere al sito utilizzando le credenziali dell'amministratore che hai creato.</p>
            <p class="text-gray-300 font-semibold">Nota: Il database MySQL è stato configurato automaticamente. Le impostazioni sono state salvate nel database.</p>
        </div>
        <div class="flex justify-center gap-4">
            <a href="{{ route('login') }}" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition">Accedi al Sito</a>
            <a href="{{ url('/') }}" class="bg-gray-700 px-8 py-3 rounded font-bold hover:bg-gray-600 transition">Vai alla Home</a>
        </div>
    </div>
</body>
</html>
