<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Incomplete Layout Requests') }}
                    </h2>
                </x-slot>

                @if (session()->has('message'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-6 flex justify-between items-center">
                    <h1 class="text-2xl font-bold">Your Incomplete Requests</h1>
                    <a href="{{ route('layout-requests.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Create New Request</a>
                </div>

                @if($drafts->isEmpty())
                    <div class="bg-gray-50 p-8 text-center rounded-lg">
                        <p class="text-gray-600">You have no incomplete layout requests.</p>
                        <a href="{{ route('layout-requests.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Create a New Request</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr>
                                    <th class="p-3 border-b text-left">Customer</th>
                                    <th class="p-3 border-b text-left">Order</th>
                                    <th class="p-3 border-b text-left">Last Updated</th>
                                    <th class="p-3 border-b text-left">Type</th>
                                    <th class="p-3 border-b text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($drafts as $draft)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-3 border-b">{{ $draft->customer ?: 'Not specified' }}</td>
                                        <td class="p-3 border-b">{{ $draft->order ?: 'Not specified' }}</td>
                                        <td class="p-3 border-b">{{ $draft->updated_at->format('M d, Y h:i A') }}</td>
                                        <td class="p-3 border-b">{{ $draft->type ?: 'Not specified' }}</td>
                                        <td class="p-3 border-b">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('layout-requests.edit', $draft->id) }}" class="bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded text-sm">
                                                    Continue
                                                </a>
                                                <button 
                                                    wire:click="deleteDraft({{ $draft->id }})" 
                                                    wire:confirm="Are you sure you want to delete this draft? This action cannot be undone." 
                                                    class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $drafts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>