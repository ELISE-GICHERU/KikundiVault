<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between item-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $chama->name }} - Vault Overview
            </h2>
            <a href="{{ route('chamas.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr, Back to My Chamas</a>
        </div>
    </x-slot>
  <div class="py-12">
     <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
           <div class=bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
               {{ session('success') }}
           </div>
        @endif


        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
              <ul class="list-disc pl-5 text-sm">
                  @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                   @endforeach
               </ul>
            </div>
         @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-1g shadow-sm">
                <p class="text-sm text-gray-500">Target Contribution</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">KES {{ number_format($chama->contribution_amount, 2) }}</p>
                <p class="text-xs text-gray-400 mt-1">Billed {{ $chama->frequency }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <p class="text-sm text-gray-500">Total Verified Pot</p>
                <p class="text-2xl font-bold text-green-600 mt-1">
                    KES {{ number_format($chama->contributions->where('status', 'verified')->sum('amount'), 2) }}
                </p>
            </div>
             
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-1g shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Add Registered Member</h3>
                    <form method="POST" action="{{ route('chamas.members.store', $chama) }}" class="space-y-3">
                        @csrf 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Member Email</label>
                            <input type="email" name="email" placeholder="member@example.com" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        </div>
                        <label class="block text-sm font-medium text-gray-700">Role</label>
                        <select name="role class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                          <option value="member">Member</option>
                          <option value="treasurer">Treasurer</option>
                        </select>
                      </div>
                      <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                        +Add Member
                      </button>
                    </form>
                 </div>
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">log M-pesa Contribution</h3
                <form method="POST" action="{{ route('chamas.contributions.store', $chama) }}" class="space-y-3">
                    @csrf 
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Amount Paid (KES)</label>
                        <input type="number" step="0.01" name="amount" value="{{ $chama->contribution_amount }}: required
                            classs="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">M-Pesa Transaction Code</label>
                        <input type="text" name=="mpesa_code" placeholder="e.g. SLN8X92K1M" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm uppercase">
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-green-700">
                        Submit Contribution
                    </button>
                  </form>
                </div>
             </div>
             <div class="bg-white overflow-hidden shadow-sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Members &amp; Payout Order</h3>
                <table class="min-w-full divided-y divide-gray-200 text-sm">
                    <thread class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Order</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Name</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Role</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Status</th>
                        </tr>
                    </thread>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($chama->members-sortBy('payout_order') as $member)
                           <tr>
                              <td class="px-4 py-2 font-semibold">#{{ $member->payout_order ?? '-' }}</td>
                              <td class="px-4 py-2">{{ $member->user->name }}</td>
                              <td class="px-4 py-2">
                                  <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    {{ ucfirst($member->status) }}
                                  </span>
                              </td>
                           </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Contribution Ledger</h3>
                @if($chama->contribution->isEmpty())
                   <p class="text-sm text-gray-500">No contribution logged yet.</p>
                @else
                   <table class="min-w-full divide-y divide-gray-200 text-sm">
                       <thread class="bg-gray-50">
                         <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Member</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Amount</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">M-Pesa Code</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Action</th>
                         </tr>
                       </thread>
                       <tbody class="divide-y divide-gray-200">
                           @foreach($chama->contributions->sortByDesc('created_at') as $contribution)
                               <tr>
                                  <td class="px-4 py-2">{{ $contribution->user->name }}</td>
                                  <td class="px-4 py-2 font-semibold">KES {{ number_format($contribution->amount, 2) }}</td>
                                  <td class="px-4 py-2 font-mono">{{ $contribution->user->name }}</td>
                                  <td class="px-4 py-2">
                                      @if($contribution->status === 'verified')
                                          <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Verified</span>
                                      @else
                                          <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                      @endif
                                  </td>
                                  <td class="px-4 py-2">
                                      @if($contribution->status === 'pending')
                                          <form method="POST" action="{{ route(contribution.verify', $contribution) }}">
                                              @csrf
                                              @method('PATCH')
                                              <button type="submit" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">
                    

