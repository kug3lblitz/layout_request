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
    public $benches = [];
    public $tanning_ledge = 'no';
    public $tanning_ledge_primary_location = '';
    public $tanning_ledge_secondary_location = '';
    public $skimmers = [];
    public $inlets = [];
    public $lights = [];
    public $ladders = [];
    public $layout_type = 'hydra';
    public $express_kit = false;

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
        'benches' => 'nullable|array',
        'benches.*.material' => 'required_with:benches|string',
        'benches.*.length' => 'required_with:benches|numeric|min:8|max:24',
        'benches.*.primary_location' => 'required_with:benches|string',
        'benches.*.secondary_location' => 'nullable|string',
        'tanning_ledge' => 'required|string|in:yes,no',
        'tanning_ledge_primary_location' => 'required_if:tanning_ledge,yes|string',
        'tanning_ledge_secondary_location' => 'nullable|string',
        'skimmers' => 'nullable|array',
        'skimmers.*.type' => 'required_with:skimmers|string',
        'skimmers.*.primary_location' => 'required_with:skimmers|string',
        'skimmers.*.secondary_location' => 'nullable|string',
        'inlets' => 'nullable|array',
        'inlets.*.primary_location' => 'required_with:inlets|string',
        'inlets.*.secondary_location' => 'nullable|string',
        'lights' => 'nullable|array',
        'lights.*.primary_location' => 'required_with:lights|string',
        'lights.*.secondary_location' => 'nullable|string',
        'ladders' => 'nullable|array',
        'ladders.*.primary_location' => 'required_with:ladders|string',
        'ladders.*.secondary_location' => 'nullable|string',
        'layout_type' => 'required|string|in:hydra,drawing',
        'express_kit' => 'boolean',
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
            'benches' => !empty($this->benches) ? json_encode($this->benches) : null,
            'tanning_ledge' => $this->tanning_ledge,
            'tanning_ledge_primary_location' => $this->tanning_ledge === 'yes' ? $this->tanning_ledge_primary_location : null,
            'tanning_ledge_secondary_location' => $this->tanning_ledge === 'yes' ? $this->tanning_ledge_secondary_location : null,
            'skimmers' => !empty($this->skimmers) ? json_encode($this->skimmers) : null,
            'inlets' => !empty($this->inlets) ? json_encode($this->inlets) : null,
            'lights' => !empty($this->lights) ? json_encode($this->lights) : null,
            'ladders' => !empty($this->ladders) ? json_encode($this->ladders) : null,
            'layout_type' => $this->layout_type,
            'express_kit' => $this->express_kit,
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

    public function addBench()
    {
        $this->benches[] = [
            'material' => '',
            'length' => 8,
            'primary_location' => '',
            'secondary_location' => '',
        ];
    }

    public function removeBench($index)
    {
        if (isset($this->benches[$index])) {
            unset($this->benches[$index]);
            $this->benches = array_values($this->benches); // Re-index array
        }
    }
    
    public function addSkimmer()
    {
        $this->skimmers[] = [
            'type' => '',
            'primary_location' => '',
            'secondary_location' => '',
        ];
    }

    public function removeSkimmer($index)
    {
        if (isset($this->skimmers[$index])) {
            unset($this->skimmers[$index]);
            $this->skimmers = array_values($this->skimmers); // Re-index array
        }
    }
    
    public function addInlet()
    {
        $this->inlets[] = [
            'primary_location' => '',
            'secondary_location' => '',
        ];
    }

    public function removeInlet($index)
    {
        if (isset($this->inlets[$index])) {
            unset($this->inlets[$index]);
            $this->inlets = array_values($this->inlets); // Re-index array
        }
    }
    
    public function addLight()
    {
        $this->lights[] = [
            'primary_location' => '',
            'secondary_location' => '',
        ];
    }

    public function removeLight($index)
    {
        if (isset($this->lights[$index])) {
            unset($this->lights[$index]);
            $this->lights = array_values($this->lights); // Re-index array
        }
    }
    
    public function addLadder()
    {
        $this->ladders[] = [
            'primary_location' => '',
            'secondary_location' => '',
        ];
    }

    public function removeLadder($index)
    {
        if (isset($this->ladders[$index])) {
            unset($this->ladders[$index]);
            $this->ladders = array_values($this->ladders); // Re-index array
        }
    }
    
    public function render()
    {
        return view('livewire.new-request')->layout('layouts.app');
    }
}
