<div>
    <div class="mb-4 flex justify-between items-center">
        <div>
            <button
                wire:click="toggleClosedRequests"
                class="px-4 py-2 {{ $showClosedRequests ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-700' }} hover:bg-gray-300 rounded-md flex items-center transition-colors duration-200"
            >
                <span class="{{ $showClosedRequests ? 'text-blue-600' : 'text-gray-600' }} mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
                {{ $showClosedRequests ? 'Hide Closed Requests' : 'Show Closed Requests' }}
                @if($showClosedRequests)
                    <span class="ml-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full">Active</span>
                @endif
            </button>
        </div>
    </div>

    <div wire:loading.delay.longer class="text-center">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-500"></div>
        <p class="mt-2">Loading requests...</p>
    </div>

    <table class="min-w-full divide-y divide-gray-200" wire:loading.remove>
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Express</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entered By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Claimed By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($requests as $request)
                <tr class="{{ $request->status === 'closed' ? 'bg-gray-50' : '' }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $request->status === 'closed' ? 'text-red-500' : 'text-green-500' }}">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $request->status === 'closed' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $request->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm {{ $request->status === 'closed' ? 'text-gray-400' : 'text-gray-500' }}">{{ $request->type }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($request->express_kit)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                EXPRESS
                            </span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm {{ $request->status === 'closed' ? 'text-gray-400' : 'text-gray-500' }}">{{ $request->customer }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm {{ $request->status === 'closed' ? 'text-gray-400' : 'text-gray-500' }}">{{ $request->enteredBy->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @if (!$request->claimed_by)
                            <button wire:click="claimRequest({{ $request->id }})" class="text-indigo-600 hover:text-indigo-900">
                                Claim
                            </button>
                        @else
                            <span class="text-gray-500">Already Claimed</span>
                        @endif
                    </td>
                     <td class="px-6 py-4 whitespace-nowrap text-sm {{ $request->status === 'closed' ? 'text-gray-400' : 'text-gray-500' }}">{{ $request->created_at->format('Y-m-d') }}</td>
                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button wire:click="viewRequest({{ $request->id }})" id="requestViewButton" class="text-indigo-600 hover:text-indigo-900 {{ $request->status === 'closed' ? 'opacity-75' : '' }}">View</button>
                        @if($request->status === 'closed')
                            <span class="ml-2 text-xs text-gray-400">(Closed)</span>
                        @endif
                     </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                        @if($showClosedRequests)
                            No layout requests found.
                        @else
                            No open layout requests found. <button wire:click="toggleClosedRequests" class="text-blue-500 underline">Show closed requests</button>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table></div>
