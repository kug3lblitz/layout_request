<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;

class LayoutRequestsDashboard extends Component
{
    public $requests = [];

    public function mount()
    {
        // Fetch all layout requests when the component is mounted
        $this->requests = LayoutRequest::with(['enteredBy', 'claimedBy'])->get();
    }

    public function viewRequest($requestId)
    {
        // Redirect to the request details page
        return redirect()->route('request-details', ['id' => $requestId]);
    }

    public function claimRequest($requestId)
    {
        // Claim the request
        $request = LayoutRequest::find($requestId);

        if ($request->claimed_by) {
            session()->flash('error', 'Request already claimed by another user.');
            return;
        }

        if ($request) {
            $request->claimed_by = auth()->id();
            $request->save();
            session()->flash('message', 'Request claimed successfully!');
        }

        $this->requests = LayoutRequest::with(['enteredBy', 'claimedBy'])->get();
    }

    public function render()
    {
        return view('livewire.layout-requests-dashboard');
    }
}
