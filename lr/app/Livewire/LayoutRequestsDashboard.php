<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;

class LayoutRequestsDashboard extends Component
{
    public $requests = [];
    public $showClosedRequests = false;

    public function mount()
    {
        // Fetch layout requests based on the filter
        $this->loadRequests();
    }
    
    public function loadRequests()
    {
        $query = LayoutRequest::with(['enteredBy', 'claimedBy']);
        
        if (!$this->showClosedRequests) {
            $query->where('status', '!=', 'closed');
        }
        
        // Order by express_kit (true first) and then by created_at (newest first)
        $query->orderByDesc('express_kit')->orderByDesc('created_at');
        
        $this->requests = $query->get();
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

        $this->loadRequests();
    }
    
    public function toggleClosedRequests()
    {
        $this->showClosedRequests = !$this->showClosedRequests;
        $this->loadRequests();
    }

    public function render()
    {
        return view('livewire.layout-requests-dashboard');
    }
}
