<div data-request-id="{{ $layoutRequest->id }}">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <h3 class="text-lg font-semibold mb-4">Comments <span class="text-sm text-blue-600">(Real-time)</span></h3>
            <div id="comment-notification" class="comment-notification hidden bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                New comment received!
            </div>
            <div>
                @if (count($comments) > 0)
                    <ul class="mb-4 space-y-4" id="comments-container">
                        @foreach ($comments as $comment)
                            <li class="p-3 bg-gray-50 rounded-lg transition-all duration-500 {{ $loop->first ? 'comment-highlight' : '' }}"
                                wire:key="comment-{{ $comment['id'] }}" id="comment-{{ $comment['id'] }}">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <strong class="text-blue-600">{{ $comment['user']['name'] }}</strong>
                                        <p class="mt-1">{{ $comment['comment'] }}</p>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $comment['created_at'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="italic text-gray-500">No comments yet.</p>
                @endif

            <form wire:submit="addComment" class="mb-6">
                <div class="mb-2">
                    <textarea wire:model="comment" rows="3" class="w-full border-gray-300 rounded-md" placeholder="Add a comment..." required></textarea>
                    @error('comment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition" wire:loading.attr="disabled">
                    <span wire:loading wire:target="addComment">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Posting...
                    </span>
                    <span wire:loading.remove wire:target="addComment">Add Comment</span>
                </button>
            </form>
            <div wire:loading wire:target="refreshComments" class="text-sm text-blue-500 animate-pulse">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-500 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Receiving new comments...
            </div>

            <script defer>
                document.addEventListener('DOMContentLoaded', function() {
                    if (window.commentListenersInitialized !== true) {
                        window.commentListenersInitialized = true;
                        console.log('Setting up comment event listeners');
                        // Store request ID in the window for debugging
                        window.currentLayoutRequestId = "{{ $layoutRequest->id }}";
                         
                        // Listen for Echo events from the bootstrap.js file
                        if (typeof window.Echo !== 'undefined') {
                            console.log('Echo is available, setting up listeners');
                            // Listen on the public channel with the Redis prefix
                            // The Redis prefix is set in config/database.php
                            const channelName = `layoutrequestservice_database_layout-request.{{ $layoutRequest->id }}`;
                            console.log('Subscribing to channel:', channelName);
                            window.Echo.channel(channelName)
                            .listen('.comment.added', (e) => {
                                console.log('Comment received via Echo:', e);
                                // Show notification
                                const notification = document.getElementById('comment-notification');
                                if (notification) {
                                    notification.classList.remove('hidden');
                                    setTimeout(() => {
                                        notification.classList.add('hidden');
                                    }, 3000);
                                }
                                 
                                // Use Livewire to refresh comments
                                if (window.Livewire) {
                                    console.log('Dispatching commentReceived event to Livewire');
                                    window.Livewire.dispatch('commentReceived', e);
                                }
                                 
                                // Animate the comments container
                                const commentsContainer = document.getElementById('comments-container');
                                if (commentsContainer) {
                                    commentsContainer.classList.add('bg-blue-50');
                                    setTimeout(() => {
                                        commentsContainer.classList.remove('bg-blue-50');
                                    }, 1000);
                                }
                            });
                        } else {
                            console.error('Laravel Echo is not initialized!');
                        }
                         
                        // Listen for Livewire events
                        document.addEventListener('livewire:initialized', () => {
                            console.log('Livewire initialized, setting up event listeners');
                             
                            // Listen for comment-received event from Livewire
                            Livewire.on('comment-received', (event) => {
                                console.log('comment-received event from Livewire:', event);
                                // Show notification
                                const notification = document.getElementById('comment-notification');
                                if (notification) {
                                    notification.classList.remove('hidden');
                                    setTimeout(() => {
                                        notification.classList.add('hidden');
                                    }, 3000);
                                }
                            });
                             
                            // Listen for comments-refreshed event from Livewire
                            Livewire.on('comments-refreshed', () => {
                                console.log('Comments refreshed by Livewire');
                                // Highlight the comments container
                                const commentsContainer = document.getElementById('comments-container');
                                if (commentsContainer) {
                                    commentsContainer.classList.add('bg-blue-50');
                                    setTimeout(() => {
                                        commentsContainer.classList.remove('bg-blue-50');
                                    }, 1000);
                                }
                            });
                        });
                    }
                });
            </script>

            @if($layoutRequest->status !== 'closed')
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Close Ticket</h3>
                    <form wire:submit="closeRequest">
                        <div class="mb-2">
                            <textarea wire:model="closingComment" rows="3" class="w-full border-gray-300 rounded-md" placeholder="Add a closing comment..." required></textarea>
                            @error('closingComment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">Close Ticket</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
