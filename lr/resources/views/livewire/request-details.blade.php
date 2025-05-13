<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Request Details') }}
                    </h2>
                </x-slot>

                <div class="mt-4">
                    <p><strong>ID:</strong> {{ $request->id }}</p>
                    <p><strong>Status:</strong> {{ $request->status }}</p>
                    <p><strong>Type:</strong> {{ $request->type }}</p>
                    <p><strong>Customer:</strong> {{ $request->customer }}</p>
                    <p><strong>Description:</strong> {{ $request->description }}</p>
                    <p><strong>Entered By:</strong> {{ $request->enteredBy->name ?? 'N/A' }}</p>
                    <p><strong>Claimed By:</strong> {{ $request->claimedBy->name ?? 'Unclaimed' }}</p>
                    <p><strong>Created At:</strong> {{ $request->created_at->format('Y-m-d') }}</p>
                    @if($request->closed_on)
                        <p><strong>Closed On:</strong> {{ \Carbon\Carbon::parse($request->closed_on)->format('Y-m-d') }}</p>
                        @if($request->closing_comment)
                            <p><strong>Closing Comment:</strong> {{ $request->closing_comment }}</p>
                        @endif
                    @endif
                </div>
                <div class="mt-4">
                @if ($request->dwg)
                    <p><strong>Attachments:</strong></p>
                    @foreach (json_decode($request->dwg, true) as $attachment)
                        @if (in_array(pathinfo($attachment, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                            <div class="mb-4">
                                <img src="{{ Storage::url($attachment) }}" alt="Attachment" class="w-1/2 h-auto">
                            </div>
                            <a href="{{ Storage::url($attachment) }}" download class="text-blue-500 underline">
                                Download Attachment
                            </a>
                        @else
                            <div class="mb-4">
                                <a href="{{ Storage::url($attachment) }}" target="_blank" class="text-blue-500 underline">
                                    Open Attachment ({{ pathinfo($attachment, PATHINFO_EXTENSION) }})
                                </a>
                                <a href="{{ Storage::url($attachment) }}" download class="text-blue-500 underline">
                                    Download Attachment
                                </a>
                            </div>
                        @endif
                    @endforeach
                @else
                    <p><strong>Attachments:</strong> No attachments uploaded.</p>
                @endif
                </div>
                <!-- Action Buttons -->
                <div class="mt-6 flex space-x-4">
                    @if($request->status != 'closed')
                        <button wire:click="confirmClose" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                            Close Request
                        </button>
                    @else
                        <button wire:click="confirmReopen" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                            Reopen Request
                        </button>
                    @endif
                </div>

                <!-- Close Request Confirmation Modal -->
                @if($closeConfirmation)
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded shadow-lg max-w-md w-full">
                            <h3 class="text-lg font-bold mb-4">Close Request</h3>
                            <p class="mb-4">Are you sure you want to close this request?</p>
                            
                            <div class="mb-4">
                                <label for="closingComment" class="block text-sm font-medium text-gray-700">Closing Comment</label>
                                <textarea 
                                    id="closingComment" 
                                    wire:model.defer="closingComment"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
                                    rows="3"
                                    placeholder="Add any final comments about this request"></textarea>
                            </div>
                            
                            <div class="flex justify-end space-x-3">
                                <button wire:click="cancelClose" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                    Cancel
                                </button>
                                <button wire:click="closeRequest" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                                    Close Request
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Reopen Request Confirmation Modal -->
                @if($reopenConfirmation)
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded shadow-lg max-w-md w-full">
                            <h3 class="text-lg font-bold mb-4">Reopen Request</h3>
                            <p class="mb-4">Are you sure you want to reopen this request?</p>
                            
                            <div class="flex justify-end space-x-3">
                                <button wire:click="cancelReopen" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                    Cancel
                                </button>
                                <button wire:click="reopenRequest" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                                    Reopen Request
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('message'))
                    <div class="mt-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('message') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @livewire('request-comments', ['requestId' => $request->id])
        </div>
    </div>
</div>
