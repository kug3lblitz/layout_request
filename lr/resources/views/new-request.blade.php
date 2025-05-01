<?php

use function Livewire\Volt\{state, rules};

// Form state
state([
    'title' => '',
    'description' => '',
    'pool_type' => '',
    'attachment' => null, // For file uploads you'll need additional configuration
]);

// Validation rules
rules([
    'title' => 'required|string|max:255',
    'description' => 'required|string',
    'pool_type' => 'required|in:inground,aboveground,spa',
    'attachment' => 'nullable|file|max:10240', // Optional, max 10MB
]);

// Methods
$submitRequest = function () {
    $this->validate();

    // Create new request logic would go here
    // Example:
    // LayoutRequest::create([
    //     'user_id' => auth()->id(),
    //     'title' => $this->title,
    //     'description' => $this->description,
    //     'pool_type' => $this->pool_type,
    // ]);

    // For file uploads, you'd handle the attachment here

    session()->flash('message', 'Request submitted successfully!');

    // Reset form
    $this->reset();

    // Or redirect
    // return redirect()->route('claimed-requests');
};
?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Layout Request') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">
                        Submit a New Layout Request
                    </h2>

                    @if (session('message'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('message') }}
                        </div>
                    @endif

                    <div class="mt-6">
                        <form wire:submit="submitRequest" class="space-y-6">
                            <div>
                                <x-input-label for="title" :value="__('Request Title')" />
                                <x-text-input id="title" wire:model="title" type="text" class="mt-1 block w-full" required />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" wire:model="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required></textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="pool_type" :value="__('Pool Type')" />
                                <select id="pool_type" wire:model="pool_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">Select Pool Type</option>
                                    <option value="inground">Inground</option>
                                    <option value="aboveground">Above Ground</option>
                                    <option value="spa">Spa/Hot Tub</option>
                                </select>
                                <x-input-error :messages="$errors->get('pool_type')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="attachment" :value="__('Attachments (Optional)')" />
                                <input id="attachment" wire:model="attachment" type="file" class="mt-1 block w-full" />
                                <div wire:loading wire:target="attachment" class="mt-2 text-sm text-gray-500">Uploading...</div>
                                <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button wire:loading.attr="disabled">
                                    <span wire:loading wire:target="submitRequest" class="mr-2">
                                        <svg class="animate-spin -ml-1 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </span>
                                    {{ __('Submit Request') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
