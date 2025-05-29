<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use App\Services\LayoutRequestNotificationService;

class LayoutRequestsDashboard extends Component
{
    public $requests = [];
    public $showClosedRequests = false;
    public $showDrafts = false;

    public function mount(): void
    {
        // Fetch layout requests based on the filter
        $this->loadRequests();
    }
    
    public function loadRequests(): void
    {
        $query = LayoutRequest::with(['enteredBy', 'claimedBy']);
        
        // Filter based on status
        if ($this->showClosedRequests && $this->showDrafts) {
            // Show closed requests OR draft requests
            $query->where(function($q) {
                $q->where('status', 'closed')
                  ->orWhere('is_draft', true);
            });
        } elseif ($this->showClosedRequests) {
            // Show ONLY closed requests
            $query->where('status', 'closed');
        } elseif ($this->showDrafts) {
            // Show ONLY draft requests
            $query->where('is_draft', true);
        } else {
            // Default view: only open requests (not drafts, not closed)
            $query->where('is_draft', false)
                  ->where('status', 'open');
        }
        
        // Order by express_kit (true first) and then by created_at (newest first)
        $query->orderByDesc('express_kit')
              ->orderByDesc('created_at');
        
        $this->requests = $query->get();
    }

    public function viewRequest(int $requestId): void
    {
        // Redirect to the request details page
        $this->redirect(route('request-details', ['id' => $requestId]));
    }

    public function claimRequest(int $requestId): void
    {
        // Claim the request
        $request = LayoutRequest::find($requestId);

        if (!$request) {
            session()->flash('error', 'Request not found.');
            return;
        }
        
        if ($request->claimed_by) {
            session()->flash('error', 'Request already claimed by another user.');
            return;
        }

        $request->claimed_by = Auth::id();
        $request->save();
        
        // Send notifications
        $notificationService = new LayoutRequestNotificationService();
        $notificationService->notifyStatusChange(
            $request,
            'claimed',
            Auth::user()
        );
        
        session()->flash('message', 'Request claimed successfully!');

        $this->loadRequests();
    }
    
    public function toggleClosedRequests(): void
    {
        $this->showClosedRequests = !$this->showClosedRequests;
        $this->loadRequests();
    }
    
    public function toggleDrafts(): void
    {
        $this->showDrafts = !$this->showDrafts;
        $this->loadRequests();
    }
    
    public function isManager(): bool
    {
        $user = Auth::user();
        return $user && method_exists($user, 'isManager') ? $user->isManager() : false;
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.layout-requests-dashboard');
    }
}