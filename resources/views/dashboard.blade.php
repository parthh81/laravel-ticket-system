<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ Auth::user()->role === 'admin' ? __('Admin Dashboard') : __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome back, {{ Auth::user()->name }}!</h3>
                    
                    <div class="flex items-center space-x-2 mb-6">
                        <span class="text-gray-600">Account Type:</span>
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full font-bold text-sm uppercase">
                            {{ Auth::user()->role }}
                        </span>
                    </div>

                    <hr class="my-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        @if(Auth::user()->role !== 'admin')
                            <div class="border rounded-lg p-6 hover:shadow-md transition">
                                <h4 class="font-bold text-lg mb-2 text-indigo-600">Need IT Support?</h4>
                                <p class="text-gray-600 mb-4">Submit a new request and our IT team will get back to you shortly.</p>
                                <a href="{{ route('tickets.create') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                                    + Create New Ticket
                                </a>
                            </div>
                        @endif

                        <div class="border rounded-lg p-6 hover:shadow-md transition">
                            <h4 class="font-bold text-lg mb-2 text-green-600">
                                {{ Auth::user()->role === 'admin' ? 'Manage Helpdesk Tickets' : 'Track Requests' }}
                            </h4>
                            <p class="text-gray-600 mb-4">
                                {{ Auth::user()->role === 'admin' ? 'View, manage, and resolve support tickets submitted by users across the system.' : 'Check the status of your existing tickets and read updates from IT.' }}
                            </p>
                            <a href="{{ route('tickets.index') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                                {{ Auth::user()->role === 'admin' ? 'View All Tickets' : 'View My Tickets' }}
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>