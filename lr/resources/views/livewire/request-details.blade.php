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
                    <p><strong>Order Number:</strong> {{ $request->order_number ?? 'N/A' }}</p>
                    
                    @if($request->express_kit)
                    <p><strong>Express Kit:</strong> <span class="inline-flex items-center rounded-md bg-red-100 px-2.5 py-0.5 text-sm font-medium text-red-800">Yes</span></p>
                    @endif
                    
                    <hr class="my-4">
                    
                    <h3 class="text-lg font-semibold mb-3">Pool Specifications</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p><strong>Shape:</strong> {{ $request->pool_shape ?: $request->type }}</p>
                            <p><strong>Width:</strong> {{ $request->width_feet }}' {{ $request->width_inches }}"</p>
                            <p><strong>Length:</strong> {{ $request->length_feet }}' {{ $request->length_inches }}"</p>
                            <p><strong>Shallow Depth:</strong> {{ $request->shallow_depth_feet }}' {{ $request->shallow_depth_inches }}"</p>
                            <p><strong>Deep Depth:</strong> {{ $request->deep_depth_feet }}' {{ $request->deep_depth_inches }}"</p>
                        </div>
                        <div>
                            <p><strong>Panel Line:</strong> {{ $request->panel_line ?? 'N/A' }}</p>
                            <p><strong>Dig Type:</strong> {{ $request->dig_type ?? 'N/A' }}</p>
                            <p><strong>Corners:</strong> {{ $request->corners ?? 'N/A' }}</p>
                            <p><strong>Corner Size:</strong> {{ $request->corner_size ?? 'N/A' }}</p>
                            <p><strong>Coping:</strong> {{ $request->coping ?? 'N/A' }}</p>
                            <p><strong>Deck Support:</strong> {{ $request->deck_support ?? 'N/A' }}</p>
                            <p><strong>Deck Support Quantity:</strong> {{ $request->deck_support_quantity ?? 'N/A' }}</p>
                            <p><strong>Auto Cover:</strong> {{ $request->auto_cover ?? 'N/A' }}</p>
                            <p><strong>Layout Type:</strong> {{ $request->layout_type === 'hydra' ? 'Hydra Layout' : 'Exactly like attached drawing(s)' }}</p>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <!-- Pool Features Section -->
                    <h3 class="text-lg font-semibold mb-2">Pool Features</h3>
                    
                    <!-- Steps -->
                    @if($request->steps && json_decode($request->steps))
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">Steps</h4>
                        <div class="pl-4 mt-2">
                            @foreach(json_decode($request->steps, true) as $index => $step)
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <p><strong>Step {{ $index + 1 }}:</strong> {{ $step['type'] ?? 'N/A' }}</p>
                                <p><strong>Material:</strong> {{ $step['material'] ?? 'N/A' }}</p>
                                <p><strong>Location:</strong> {{ $step['primary_location'] ?? 'N/A' }}</p>
                                @if(!empty($step['secondary_location']))
                                <p><strong>Alignment:</strong> {{ $step['secondary_location'] }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Benches -->
                    @if($request->benches && json_decode($request->benches))
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">Benches/Swimouts</h4>
                        <div class="pl-4 mt-2">
                            @foreach(json_decode($request->benches, true) as $index => $bench)
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <p><strong>Bench {{ $index + 1 }}:</strong></p>
                                <p><strong>Material:</strong> {{ $bench['material'] ?? 'N/A' }}</p>
                                <p><strong>Length:</strong> {{ $bench['length'] ?? 'N/A' }} ft</p>
                                <p><strong>Location:</strong> {{ $bench['primary_location'] ?? 'N/A' }}</p>
                                @if(!empty($bench['secondary_location']))
                                <p><strong>Alignment:</strong> {{ $bench['secondary_location'] }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Tanning Ledge -->
                    @if($request->tanning_ledge === 'Yes')
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">Tanning Ledge</h4>
                        <div class="pl-4 mt-2">
                            <p><strong>Location:</strong> {{ $request->tanning_ledge_primary_location ?? 'N/A' }}</p>
                            @if($request->tanning_ledge_secondary_location)
                            <p><strong>Alignment:</strong> {{ $request->tanning_ledge_secondary_location }}</p>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <!-- Skimmers -->
                    @if($request->skimmers && json_decode($request->skimmers))
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">Skimmers</h4>
                        <div class="pl-4 mt-2">
                            @foreach(json_decode($request->skimmers, true) as $index => $skimmer)
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <p><strong>Skimmer {{ $index + 1 }}:</strong> {{ $skimmer['type'] ?? 'N/A' }}</p>
                                <p><strong>Location:</strong> {{ $skimmer['primary_location'] ?? 'N/A' }}</p>
                                @if(!empty($skimmer['secondary_location']))
                                <p><strong>Alignment:</strong> {{ $skimmer['secondary_location'] }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Inlets/Outlets -->
                    @if($request->inlets && json_decode($request->inlets))
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">Inlets/Outlets</h4>
                        <div class="pl-4 mt-2">
                            @foreach(json_decode($request->inlets, true) as $index => $inlet)
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <p><strong>Inlet/Outlet {{ $index + 1 }}:</strong></p>
                                <p><strong>Location:</strong> {{ $inlet['primary_location'] ?? 'N/A' }}</p>
                                @if(!empty($inlet['secondary_location']))
                                <p><strong>Alignment:</strong> {{ $inlet['secondary_location'] }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Lights -->
                    @if($request->lights && json_decode($request->lights))
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">Large Lights</h4>
                        <div class="pl-4 mt-2">
                            @foreach(json_decode($request->lights, true) as $index => $light)
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <p><strong>Light {{ $index + 1 }}:</strong></p>
                                <p><strong>Location:</strong> {{ $light['primary_location'] ?? 'N/A' }}</p>
                                @if(!empty($light['secondary_location']))
                                <p><strong>Alignment:</strong> {{ $light['secondary_location'] }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Ladders -->
                    @if($request->ladders && json_decode($request->ladders))
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700">In-wall Ladders</h4>
                        <div class="pl-4 mt-2">
                            @foreach(json_decode($request->ladders, true) as $index => $ladder)
                            <div class="mb-3 pb-2 border-b border-gray-200">
                                <p><strong>Ladder {{ $index + 1 }}:</strong></p>
                                <p><strong>Location:</strong> {{ $ladder['primary_location'] ?? 'N/A' }}</p>
                                @if(!empty($ladder['secondary_location']))
                                <p><strong>Alignment:</strong> {{ $ladder['secondary_location'] }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <hr class="my-4">
                    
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
                        
                        @can('assign', $request)
                            <button wire:click="confirmAssignUser" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Assign Request
                            </button>
                        @endcan
                    @else
                        <button wire:click="confirmReopen" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                            Reopen Request
                        </button>
                        
                        @can('assign', $request)
                            <button wire:click="confirmAssignUser" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Reassign Request
                            </button>
                        @endcan
                    @endif
                </div>

                <!-- Close Request Confirmation Modal -->
                @if($closeConfirmation)
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded shadow-lg max-w-md w-full">
                            <h3 class="text-lg font-bold mb-4">Close Request</h3>
                            <p class="mb-4">Are you sure you want to close this request?</p>
                            
                            <div class="mb-4">
                                <label for="drawingNumber" class="block text-sm font-medium text-gray-700">Drawing Number</label>
                                <input 
                                    id="drawingNumber"
                                    type="text"
                                    wire:model.defer="drawingNumber"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
                                    placeholder="Enter drawing number (e.g., DWG-2024-001)"
                                    required
                                />
                                @error('drawingNumber') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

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
                
                <!-- Assign User Modal -->
                @if($assignUserConfirmation)
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded shadow-lg max-w-md w-full">
                            <h3 class="text-lg font-bold mb-4">Assign Request</h3>
                            <p class="mb-4">Select a user to assign this request to:</p>
                            
                            <div class="mb-4">
                                <label for="userSelect" class="block text-sm font-medium text-gray-700">Select User</label>
                                <select
                                    id="userSelect"
                                    wire:model="selectedUserId"
                                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                                >
                                    <option value="">Select a user...</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedUserId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="flex justify-end space-x-3">
                                <button wire:click="cancelAssignUser" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                    Cancel
                                </button>
                                <button wire:click="assignUser" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                    Assign User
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
