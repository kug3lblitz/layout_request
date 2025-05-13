<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RequestDetails extends Component
{

    public $request;
    public $closeConfirmation = false;
    public $closingComment = '';
    public $reopenConfirmation = false;

    public function mount($id)
    {
        // Fetch the layout request by ID
        $this->request = LayoutRequest::findOrFail($id);
    }

    public function confirmClose()
    {
        $this->closeConfirmation = true;
    }

    public function cancelClose()
    {
        $this->closeConfirmation = false;
        $this->closingComment = '';
    }
    
    public function confirmReopen()
    {
        $this->reopenConfirmation = true;
    }
    
    public function cancelReopen()
    {
        $this->reopenConfirmation = false;
    }

    public function closeRequest()
    {
        // Update the layout request status
        $this->request->status = 'closed';
        $this->request->closed_on = Carbon::now();
        $this->request->closing_comment = $this->closingComment;
        $this->request->save();
        
        // Reset the form
        $this->closeConfirmation = false;
        $this->closingComment = '';
        
        // Fetch fresh data
        $this->request = LayoutRequest::findOrFail($this->request->id);
        
        session()->flash('message', 'Request has been closed successfully.');
    }
    
    public function reopenRequest()
    {
        // Update the layout request status
        $this->request->status = 'open';
        $this->request->closed_on = null;
        $this->request->save();
        
        // Reset the confirmation modal
        $this->reopenConfirmation = false;
        
        // Fetch fresh data
        $this->request = LayoutRequest::findOrFail($this->request->id);
        
        session()->flash('message', 'Request has been reopened successfully.');
    }

    // Pass Carbon to the view
    public function render()
    {
        return view('livewire.request-details', [
            'carbon' => new \Carbon\Carbon()
        ])->layout('layouts.app');
    }
}
