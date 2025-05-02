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

                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-900">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
