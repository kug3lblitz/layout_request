<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;

class ClaimedRequests extends Component
{
    public $requests = [];

    public function mount()
    {
        $this->loadRequests();
    }

    public function loadRequests()
    {
        $this->requests = LayoutRequest::where('claimed_by', auth()->id())->get();
    }

    public function unclaim($id)
    {
        $request = LayoutRequest::findOrFail($id);

        if ($request->claimed_by === auth()->id()) {
            $request->claimed_by = null;
            $request->save();
        }

        $this->loadRequests(); // Refresh the list
        session()->flash('message', 'Request unclaimed successfully!');
    }

    public function render()
    {
        return view('livewire.claimed-requests', [
            'requests' => $this->requests,
        ])->layout('layouts.app');
    }
}
