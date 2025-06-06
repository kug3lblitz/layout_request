<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Claimed Layout Requests') }}
                    </h2>
                </x-slot>

                <div class="flex justify-end mb-4">
                    <button wire:click="refresh" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Refresh List
                    </button>
                </div>

                <div class="mt-6">
                    <div wire:loading.delay.longer class="text-center">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-500"></div>
                        <p class="mt-2">Loading requests...</p>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200" wire:loading.remove>
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($requests as $request)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $request->customer }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->type }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm {{ $request->status === 'closed' ? 'text-red-500 font-medium' : 'text-green-500' }}">{{ $request->status }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button wire:click="viewRequest({{ $request->id }})" class="text-blue-600 hover:text-blue-900 mr-4">View</button>
                                    @if($request->status !== 'closed')
                                    <button wire:click="unclaim({{ $request->id }})" class="text-red-600 hover:text-red-900">Unclaim</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No claimed requests found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if(session('message'))
                        <div class="mt-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('message') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
