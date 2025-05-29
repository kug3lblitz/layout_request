<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;

class LayoutRequestsDashboard extends Component
{
    public $requests = [];
    public $showClosedRequests = false;
    public $showDrafts = false;
    public $filteredRequests = [];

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
        
        $allRequests = $query->get();
        
        // Filter requests based on draft status and user permissions
        $this->requests = $allRequests->filter(function($request) {
            return $request->canView($this->showDrafts);
        });
    }

    public function viewRequest($requestId)
    {
        // Get the request
        $request = LayoutRequest::find($requestId);
        
        if (!$request) {
            session()->flash('error', 'Request not found.');
            return;
        }
        
        // Check authorization
        if (!auth()->user()->can('view', $request)) {
            session()->flash('error', 'You do not have permission to view this request.');
            return;
        }
        
        // Redirect to the request details page
        return redirect()->route('request-details', ['id' => $requestId]);
    }

    public function claimRequest($requestId)
    {
        // Claim the request
        $request = LayoutRequest::find($requestId);
        
        if (!$request) {
            session()->flash('error', 'Request not found.');
            return;
        }

        // Check authorization
        if (!auth()->user()->can('claim', $request)) {
            if ($request->claimed_by) {
                session()->flash('error', 'Request already claimed by another user.');
            } else if ($request->is_draft) {
                session()->flash('error', 'You cannot claim this draft request.');
            } else {
                session()->flash('error', 'You do not have permission to claim this request.');
            }
            return;
        }

        $request->claimed_by = auth()->id();
        $request->save();
        session()->flash('message', 'Request claimed successfully! Note: Managers can reassign this request if needed.');

        $this->loadRequests();
    }
    
    public function toggleClosedRequests()
    {
        $this->showClosedRequests = !$this->showClosedRequests;
        $this->loadRequests();
    }
    
    public function toggleDrafts()
    {
        $this->showDrafts = !$this->showDrafts;
        $this->loadRequests();
    }
    
    public function isManager()
    {
        return Auth::user() && Auth::user()->isManager();
    }

    public function render()
    {
        return view('livewire.layout-requests-dashboard');
    }
}
