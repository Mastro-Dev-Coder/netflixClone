<x-layout-installer>
    <div class="flex justify-between mb-8">
        <span class="text-gray-500">Step 1: Termini</span>
        <span class="text-red-600 font-bold">Step 2: Requisiti</span>
        <span class="text-gray-500">Step 3: Database</span>
        <span class="text-gray-500">Step 4: Admin</span>
    </div>
    <h1 class="text-3xl font-bold mb-6 text-center text-red-600 uppercase tracking-widest">Requisiti di Sistema</h1>
    <div class="bg-gray-900 p-6 rounded mb-6 text-gray-400 text-sm">
        <table class="w-full">
            @foreach($requirements as $requirement => $status)
            <tr class="border-b border-gray-800">
                <td class="py-3 px-4 font-semibold text-gray-300">{{ $requirement }}</td>
                <td class="py-3 px-4 text-right">
                    @if($status)
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold uppercase tracking-wider">OK</span>
                    @else
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold uppercase tracking-wider">ERRORE</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    <div class="flex justify-between">
        <a href="{{ route('install.step1') }}" class="text-gray-500 hover:text-gray-300 transition font-bold py-3 px-8">Indietro</a>
        <a href="{{ route('install.step3') }}" class="bg-red-600 px-8 py-3 rounded font-bold hover:bg-red-700 transition">Continua</a>
    </div>
</x-layout-installer>
