<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Installazione - Netflix Clone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-900">
    <div class="w-full max-w-2xl p-8 bg-gray-700/70 bg-opacity-90 text-white rounded-lg shadow-2xl border border-gray-800">
        {{ $slot }}
    </div>
</body>

</html>
