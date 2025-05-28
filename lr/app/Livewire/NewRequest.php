<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\LayoutRequest;

class NewRequest extends Component
{

    use WithFileUploads;

    public $cname;
    public $order;
    public $pool_shape;
    public $width_feet;
    public $width_inches;
    public $length_feet;
    public $length_inches;
    public $shallow_depth_feet;
    public $shallow_depth_inches;
    public $deep_depth_feet;
    public $deep_depth_inches;
    public $panel_line;
    public $dig_type;
    public $corners;
    public $corner_size;
    public $coping;
    public $deck_support;
    public $deck_support_quantity;
    public $auto_cover;
    public $description;
    public $attachments = [];
    public $steps = [];

    protected $rules = [
        'cname' => 'required|string|max:255',
        'order' => 'required|string|max:255',
        'pool_shape' => 'required|string',
        'width_feet' => 'required|numeric|min:0',
        'width_inches' => 'required|numeric|min:0|max:11',
        'length_feet' => 'required|numeric|min:0',
        'length_inches' => 'required|numeric|min:0|max:11',
        'shallow_depth_feet' => 'required|numeric|min:0',
        'shallow_depth_inches' => 'required|numeric|min:0|max:11',
        'deep_depth_feet' => 'required|numeric|min:0',
        'deep_depth_inches' => 'required|numeric|min:0|max:11',
        'panel_line' => 'required|string',
        'dig_type' => 'required|string',
        'corners' => 'required|string',
        'corner_size' => 'required_if:corners,radius,diagonal',
        'coping' => 'required|string',
        'deck_support' => 'required|string',
        'deck_support_quantity' => 'required_if:deck_support,hpsfods|nullable|integer|min:1',
        'auto_cover' => 'required|string',
        'description' => 'required|string|max:1000',
        'attachments.*' => 'nullable|file|max:10240', // 10MB max per file, validate each
        'steps' => 'nullable|array',
        'steps.*.material' => 'required_with:steps|string',
        'steps.*.type' => 'required_with:steps|string',
        'steps.*.primary_location' => 'required_with:steps|string',
        'steps.*.secondary_location' => 'nullable|string',
    ];

    public function submitRequest()
    {
        $this->validate();

        // save to db
        $layoutRequest = LayoutRequest::create([
            'status' => 'open',
            'type' => $this->pool_shape,
            'entered_by' => auth()->id(),
            'customer' => $this->cname,
            'order_number' => $this->order,
            'description' => $this->description,
            'width_feet' => $this->width_feet,
            'width_inches' => $this->width_inches,
            'length_feet' => $this->length_feet,
            'length_inches' => $this->length_inches,
            'shallow_depth_feet' => $this->shallow_depth_feet,
            'shallow_depth_inches' => $this->shallow_depth_inches,
            'deep_depth_feet' => $this->deep_depth_feet,
            'deep_depth_inches' => $this->deep_depth_inches,
            'panel_line' => $this->panel_line,
            'dig_type' => $this->dig_type,
            'corners' => $this->corners,
            'corner_size' => $this->corner_size,
            'coping' => $this->coping,
            'deck_support' => $this->deck_support,
            'deck_support_quantity' => $this->deck_support_quantity,
            'auto_cover' => $this->auto_cover,
            'steps' => !empty($this->steps) ? json_encode($this->steps) : null,
        ]);

        // handle file uploads
        $paths = [];
        foreach ($this->attachments as $attachment) {
            $paths[] = $attachment->store('attachments', 'public');
        }

        if (!empty($paths)) {
            $layoutRequest->dwg = json_encode($paths);
            $layoutRequest->save();
        }

        session()->flash('message', 'Request submitted successfully!');
        $this->reset();
    }

    public function addStep()
    {
        $this->steps[] = [
            'material' => '',
            'type' => '',
            'primary_location' => '',
            'secondary_location' => '',
        ];
    }

    public function removeStep($index)
    {
        if (isset($this->steps[$index])) {
            unset($this->steps[$index]);
            $this->steps = array_values($this->steps); // Re-index array
        }
    }

    public function render()
    {
        return view('livewire.new-request')->layout('layouts.app');
    }
}
