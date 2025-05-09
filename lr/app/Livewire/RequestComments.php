<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use App\Events\CommentAdded;
use Illuminate\Support\Facades\Log;

class RequestComments extends Component
{
    public $layoutRequest;
    public $comment = '';
    public $closingComment = '';

    // This will be filled by the subscription from Echo
    public $comments = [];

    // We'll set up listeners in getListeners() to target specific channels
    protected $listeners = [];

    public function mount($requestId)
    {
        $this->layoutRequest = LayoutRequest::with(['comments.user'])->findOrFail($requestId);
        $this->refreshComments();
    }

    public function getListeners()
    {
        return [
            // For socket.io based Echo server with Redis prefix
            "echo:layoutrequestservice_database_layout-request.{$this->layoutRequest->id},comment.added" => 'handleEchoEvent',
            // Include the standard Livewire refresh listener
            'refreshComments' => 'refreshComments',
            // Add a direct event listener from JS
            'commentReceived' => 'refreshComments'
        ];
    }

    public function handleEchoEvent($event)
    {
        // Log the event for debugging
        Log::info('Comment received via broadcast', ['event' => $event]);

        // Add a flash message for debugging
        session()->flash('message', 'New comment received via broadcast!');

        // Refresh comments
        $this->refreshComments();

        // Notify the browser for UI updates - using dispatch
        $this->dispatch('comment-received', $event);
    }

    public function refreshComments()
    {
        // Refresh data without a full page reload
        $this->layoutRequest = LayoutRequest::with(['comments.user'])->findOrFail($this->layoutRequest->id);
        
        // Format each comment before converting to array
        $formattedComments = $this->layoutRequest->comments->map(function($comment) {
            $commentArray = $comment->toArray();
            $commentArray['created_at'] = $comment->created_at->setTimezone('America/New_York')->format('M d, Y g:iA T');
            return $commentArray;
        });
        
        $this->comments = $formattedComments->sortByDesc('created_at')->values()->toArray();

        // Dispatch an event to notify the UI that comments were refreshed
        $this->dispatch('comments-refreshed');
    }

    public function addComment()
    {
        $this->validate([
            'comment' => 'required|string',
        ]);

        $newComment = $this->layoutRequest->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $this->comment,
        ]);

        $this->comment = '';

        // Broadcast the event
        event(new CommentAdded($newComment));
    }

    public function closeRequest()
    {
        $this->validate([
            'closingComment' => 'required|string',
        ]);

        $this->layoutRequest->update([
            'status' => 'closed',
            'closing_comment' => $this->closingComment,
        ]);

        return redirect()->route('dashboard')->with('message', 'Request closed successfully!');
    }

    public function render()
    {
        // Ensure comments are properly sorted and formatted for the view
        // Always convert to an array of arrays for consistency in the blade template
        if (empty($this->comments)) {
            $this->refreshComments();
        }

        $commentsForView = is_array($this->comments) ? $this->comments : collect($this->comments)->toArray();

        return view('livewire.request-comments', [
            'comments' => $commentsForView,
        ]);
    }
}
