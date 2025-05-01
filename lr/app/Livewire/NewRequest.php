<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\LayoutRequest;

class NewRequest extends Component
{

    use WithFileUploads;

    public $title;
    public $description;
    public $pool_type;
    public $attachment;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:1000',
        'pool_type' => 'required|string|max:255',
        'attachment' => 'nullable|file|max:10240', // 10MB max
    ];

    public function submitRequest()
    {
        $this->validate();

        // save to db
        $layoutRequest = LayoutRequest::create([
            'status' => 'open',
            'type' => $this->pool_type,
            'entered_by' => auth()->id(),
            'customer' => "Customer Name",
            'title' => $this->title,
            'description' => $this->description,
        ]);

        if ($this->attachment) {
            $path = $this->attachment->store('attachments');
            $layoutRequest->dwg = $path;
            $layoutRequest->save();
        }

        session()->flash('message', 'Request submitted successfully!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.new-request')->layout('layouts.app');
    }
}
