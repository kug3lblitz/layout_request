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
            </div>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Comments</h3>
                    @if ($request->comments->isNotEmpty())
                        <ul class="mb-4">
                            @foreach ($request->comments as $comment)
                                <li class="mb-2">
                                    <strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}
                                    <span class="text-sm text-gray-500">({{ $comment->created_at->format('F d, Y H:i') }})</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>No comments yet.</p>
                    @endif

                    <form method="POST" action="{{ route('comments.store', $request->id) }}" class="mb-6">
                        @csrf
                        <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-md" placeholder="Add a comment..." required></textarea>
                        <button type="submit" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded-md">Add Comment</button>
                    </form>

                    <h3 class="text-lg font-semibold mb-4">Close Ticket</h3>
                    <form method="POST" action="{{ route('requests.close', $request->id) }}">
                        @csrf
                        <textarea name="closing_comment" rows="3" class="w-full border-gray-300 rounded-md" placeholder="Add a closing comment..." required></textarea>
                        <button type="submit" class="mt-2 px-4 py-2 bg-red-500 text-white rounded-md">Close Ticket</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
