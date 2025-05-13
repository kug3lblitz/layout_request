<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Comment;
use App\Models\LayoutRequest;
use App\Events\CommentAdded;
use Illuminate\Support\Facades\Auth;

class RequestComments extends Component
{
    public $comments = [];
    public $layoutRequest;
    public $comment = '';

    protected $listeners = ['commentReceived' => 'refreshComments'];

    public function mount($requestId)
    {
        $this->layoutRequest = LayoutRequest::findOrFail($requestId);
        $this->loadComments();
    }

    public function loadComments()
    {
        $this->comments = Comment::where('layout_request_id', $this->layoutRequest->id)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->toArray();
    }

    public function refreshComments()
    {
        $this->loadComments();
    }

    public function addComment()
    {
        $this->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'layout_request_id' => $this->layoutRequest->id,
            'user_id' => Auth::id(),
            'comment' => $this->comment,
            'comment_type' => 'user',
        ]);

        event(new CommentAdded($comment));

        $this->comment = '';
        $this->loadComments();
    }

    public function render()
    {
        return view('livewire.request-comments');
    }
}
