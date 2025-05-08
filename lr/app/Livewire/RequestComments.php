<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Comment;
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
    protected $listeners = ['echo-new-comment' => 'refreshComments'];

    public function mount($requestId)
    {
        $this->layoutRequest = LayoutRequest::with(['comments.user'])->findOrFail($requestId);
        $this->comments = $this->layoutRequest->comments->sortByDesc('created_at')->values()->toArray();
    }

    public function getListeners()
    {
        return [
            // For socket.io based Echo server
            "echo-private:layout-request.{$this->layoutRequest->id},.comment.added" => 'handleEchoEvent',
            // Include the standard Livewire refresh listener
            'refreshComments' => 'refreshComments'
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
        
        // Notify the browser for UI updates
        $this->dispatch('comment-received', $event);
    }
    
    public function refreshComments()
    {
        // Refresh data without a full page reload
        $this->layoutRequest = LayoutRequest::with(['comments.user'])->findOrFail($this->layoutRequest->id);
        $this->comments = $this->layoutRequest->comments->sortByDesc('created_at')->values()->toArray();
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
        
        // Re-fetch the layout request to get updated comments
        $this->refreshComments();
        
        // Notify other Livewire components on the same page
        $this->dispatch('echo-new-comment');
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
        // Ensure $this->comments is always an array of arrays for consistency
        // This assumes mount() and refreshComments() correctly populate $this->comments as an array.
        $commentsForView = is_array($this->comments) ? $this->comments : collect($this->comments)->toArray();

        return view('livewire.request-comments', [
            'comments' => $commentsForView,
        ]);
    }
}