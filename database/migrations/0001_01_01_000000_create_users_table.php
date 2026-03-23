<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Tickets') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600 uppercase text-xs">
                            <th class="py-3 px-4 font-semibold">User</th>
                            <th class="py-3 px-4 font-semibold">Title</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Created</th>
                            
                            {{-- UPDATED: Now checks the 'role' column --}}
                            @if(auth()->user()->role === 'admin')
                                <th class="py-3 px-4 font-semibold text-center">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($tickets as $ticket)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="py-4 px-4 text-sm text-gray-700">
                                    <div class="font-medium text-gray-900">{{ $ticket->user->name ?? 'System' }}</div>
                                    <div class="text-xs text-gray-500">{{ $ticket->user->email ?? '' }}</div>
                                </td>
                                <td class="py-4 px-4 font-medium text-gray-800">
                                    {{ $ticket->title }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @php
                                        // Dynamically set the badge color based on status
                                        $statusColor = match($ticket->status) {
                                            'open' => 'bg-green-100 text-green-800',
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'resolved' => 'bg-blue-100 text-blue-800',
                                            'closed' => 'bg-gray-100 text-gray-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusColor }}">
                                        {{ strtoupper($ticket->status ?? 'open') }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-500 text-right">
                                    {{ $ticket->created_at->diffForHumans() }}
                                </td>
                                
                                {{-- UPDATED: Now checks the 'role' column --}}
                                @if(auth()->user()->role === 'admin')
                                    <td class="py-4 px-4 text-center">
                                        <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" 
                                                    class="text-sm py-1 px-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                                                <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                            </select>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                {{-- UPDATED: Now checks the 'role' column for the colspan --}}
                                <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="text-center py-12 text-gray-500">
                                    <div class="text-lg font-medium mb-2">No tickets found</div>
                                    <p class="text-sm">There are currently no support tickets in the system.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>  $user = App\Models\User::where('email', 'admin@test.com')->first();