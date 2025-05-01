<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;

class RequestDetails extends Component
{

    public $request;

    public function mount($id)
    {
        // Fetch the layout request by ID
        $this->request = LayoutRequest::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.request-details')->layout('layouts.app');
    }
}
