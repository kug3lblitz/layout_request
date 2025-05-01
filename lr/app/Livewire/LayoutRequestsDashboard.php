<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;

class LayoutRequestsDashboard extends Component
{
    public $requests = [];
    public $loading = true;

    public function mount()
    {
        // Fetch all layout requests when the component is mounted
        $this->requests = LayoutRequest::with(['enteredBy', 'claimedBy'])->get();
        $this->loading = false;
    }

    public function viewRequest($requestId)
    {
        // Redirect to the request details page
        return redirect()->route('request-details', ['id' => $requestId]);
    }

    public function render()
    {
        return view('livewire.layout-requests-dashboard');
    }
}
