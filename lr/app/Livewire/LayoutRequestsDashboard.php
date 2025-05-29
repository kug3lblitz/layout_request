<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
        
        // Check for flash message from form submission
        if (session()->has('message')) {
            \Log::info('Dashboard received flash message: ' . session('message'));
        }
    }
    
    public function loadRequests()
    {
        \Log::info('Loading requests. showClosedRequests: ' . ($this->showClosedRequests ? 'true' : 'false') . ', showDrafts: ' . ($this->showDrafts ? 'true' : 'false'));
        
        $query = LayoutRequest::with(['enteredBy', 'claimedBy']);
        
        // If we're not showing drafts, exclude draft requests
        if (!$this->showDrafts) {
            $query->where('is_draft', false);
        }
        
        if (!$this->showClosedRequests) {
            $query->where('status', '!=', 'closed');
        }
        
        // Order by express_kit (true first) and then by created_at (newest first)
        $query->orderByDesc('express_kit')->orderByDesc('created_at');
        
        $allRequests = $query->get();
        \Log::info('Total requests before filtering: ' . $allRequests->count());
        
        // Filter requests based on draft status and user permissions
        $this->requests = $allRequests->filter(function($request) {
            // Debug request properties
            \Log::info('Processing request', [
                'id' => $request->id,
                'is_draft' => $request->is_draft ? 'true' : 'false',
                'status' => $request->status,
                'entered_by' => $request->entered_by,
                'claimed_by' => $request->claimed_by,
                'current_user' => auth()->id()
            ]);
            
            // Always show non-draft requests
            if (!$request->is_draft) {
                \Log::info("Request {$request->id} is not a draft, showing");
                return true;
            }
            
            // Show drafts only if showDrafts is enabled and user has permission
            $canView = $request->canView($this->showDrafts);
            \Log::info("Request {$request->id} is a draft, canView: " . ($canView ? 'true' : 'false'));
            return $canView;
        });
        
        \Log::info('Filtered requests count: ' . $this->requests->count());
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
        \Log::info('Toggled drafts visibility to: ' . ($this->showDrafts ? 'visible' : 'hidden'));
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
