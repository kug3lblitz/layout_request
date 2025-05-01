<?php

use function Livewire\Volt\{state, computed};

// State definitions
state([
    'requests' => [],
    'loading' => true,
]);

// Lifecycle hooks
$mount = function () {
    // This would fetch your claimed requests from the database
    // For now using empty array as placeholder
    $this->requests = [];
    $this->loading = false;
};

// Methods
$viewRequest = function ($requestId) {
    // Navigate to request details or open modal
};

$unclaim = function ($requestId) {
    // Logic to unclaim a request
};

// You could add computed properties if needed
?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Claimed Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">
                        Claimed Layout Requests
                    </h2>

                    <div class="mt-6">
                        <div wire:loading.delay.longer wire:target="mount" class="text-center">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-500"></div>
                            <p class="mt-2">Loading requests...</p>
                        </div>

                        <table class="min-w-full divide-y divide-gray-200" wire:loading.remove>
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Claimed</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @if(empty($requests))
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                        No claimed requests found
                                    </td>
                                </tr>
                                @else
                                @foreach($requests as $request)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $request->customer_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->status }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->claimed_at }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button wire:click="viewRequest({{ $request->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">View</button>
                                        <button wire:click="unclaim({{ $request->id }})" class="text-red-600 hover:text-red-900">Unclaim</button>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
