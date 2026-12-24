<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create a New Chama
        </h2>
    </x-slot>

    <div class="py-12">
       <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
           <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
              @if ($errors->any())
               <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-7000 rounded">
                  <ul class="list-disc pl-5 text-sm">
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
                </div>
              @endif
              <form method="POST" action="{{ route('chamas.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Chama Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                    <textarea name="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contribution Amount (KES)</label>
                        <input type="number" step="0.01" name="contribution_amount" value="{{ old('contribution') }}" required
                        
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Frequency</label>
                        <select name="frequency" class=mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500">
                            <option value="monthly">Monthly</option>
                            <option value="weekly">Weekly</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('chamas.index') }}" class="px-4 py-2 border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">
                    create Chama
                </button>
             </div>
          </form>
        </div>
      </div>
    </div>
</x-app-layout>




