<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Chamas (KikundiVault)
            </h2>
            <a href="{{ route('chamas.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:indigo-700">
                + New Chama
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($chamas->isEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                You haven't joined or created any Chama yet. Click "+ New Chama" to start one!
           </div>
           @else
               <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($chamas as $chama)
                        <div class="bg-white overflow-hidden shadow-sw sm:rounded-lg p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">{{ $chama->name }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $chama->description ?? 'No description provided.' }}</p>
                            <div class="mt-4 text-sm text-gray-700 space-y-1">
                                <p><span> class="font-semibold">Contribution:</span> KES {{ number_format($chama->contribution_amount, 2) }} ({{ ucfirst($chama->frequency) }})</p>
                                <p><span class="font-semibold">Members:</span> {{ $chama->members_count }}</p>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('chamas.show', $chama) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                    Open Vault &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
