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
                        @php
                            $completedDrawingPath = null;
                            
                            // Look for a PDF in the dwg field that could be a completed drawing
                            if($request->dwg) {
                                $attachments = json_decode($request->dwg, true);
                                if(is_array($attachments) && count($attachments) > 0) {
                                    // Get the last attachment added after the request was closed
                                    $latestAttachment = end($attachments);
                                    if(is_string($latestAttachment)) {
                                        $completedDrawingPath = $latestAttachment;
                                    }
                                }
                            }
                        @endphp
                        
                        @if($completedDrawingPath)
                            <p><strong>Completed Drawing:</strong> 
                                <a href="{{ Storage::url($completedDrawingPath) }}" target="_blank" class="text-blue-600 hover:underline">
                                    View PDF
                                </a>
                                <a href="{{ Storage::url($completedDrawingPath) }}" download class="ml-2 text-blue-600 hover:underline">
                                    Download
                                </a>
                                <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">
                                    COMPLETED DRAWING
                                </span>
                            </p>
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
                                <label for="completedDrawing" class="block text-sm font-medium text-gray-700">Upload Completed Drawing (PDF only)</label>
                                <input 
                                    id="completedDrawing"
                                    type="file"
                                    wire:model="completedDrawing"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
                                    accept=".pdf"
                                />
                                @error('completedDrawing') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                
                                <div class="mt-4">
                                    <label for="notificationEmails" class="block text-sm font-medium text-gray-700">Additional Notification Emails</label>
                                    <p class="text-xs text-gray-500 mb-1">Comma-separated list of emails (the requester will automatically be notified)</p>
                                    <input
                                        id="notificationEmails"
                                        type="text"
                                        wire:model.defer="notificationEmails"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
                                        placeholder="email1@example.com, email2@example.com"
                                    />
                                    @error('notificationEmails') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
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
                
                @if(session('error'))
                    <div class="mt-4 p-4 bg-red-100 text-red-700 rounded">
                        {{ session('error') }}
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
