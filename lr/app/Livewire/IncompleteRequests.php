<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class IncompleteRequests extends Component
{
    use WithPagination;

    protected $listeners = ['requestDeleted' => 'render'];

    public function deleteDraft($id)
    {
        $draft = LayoutRequest::where('id', $id)
            ->where('entered_by', Auth::id())
            ->where('is_draft', true)
            ->first();

        if ($draft) {
            $draft->delete();
            $this->dispatch('requestDeleted');
            session()->flash('message', 'Draft deleted successfully!');
        } else {
            session()->flash('error', 'Draft not found or you do not have permission to delete it.');
        }
    }

    public function render()
    {
        // Get all drafts for the current user
        $drafts = LayoutRequest::where('entered_by', Auth::id())
            ->where('is_draft', true)
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('livewire.incomplete-requests', [
            'drafts' => $drafts
        ])->layout('layouts.app');
    }
}