<x-layout-installer>
    <div class="flex justify-between mb-8">
        <span class="text-red-600 font-bold">Step 1: Termini</span>
        <span class="text-gray-500">Step 2: Requisiti</span>
        <span class="text-gray-500">Step 3: Database</span>
        <span class="text-gray-500">Step 4: Admin</span>
    </div>
    <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Termini di Utilizzo</h1>
    <div class="bg-gray-900 p-6 rounded mb-6 h-64 overflow-y-auto text-gray-400 text-sm">
        <p class="mb-4">Benvenuto nell'installer di Netflix Clone SaaS.</p>
        <p class="mb-4">Questo software è fornito "così com'è", senza garanzie di alcun tipo. Utilizzandolo, accetti di non violare i diritti di proprietà intellettuale e di non utilizzare il software per scopi illegali.</p>
        <p class="mb-4">Tutte le configurazioni saranno salvate nel database locale (tabella 'settings') per garantire la massima pulizia del file .env.</p>
        <p>Procedendo, dichiari di aver letto e accettato i termini.</p>
    </div>
    <div class="flex justify-end">
        <a href="{{ route('install.step2') }}" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition">Accetto e Continua</a>
    </div>
</x-layout-installer>
