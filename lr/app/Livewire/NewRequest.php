<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\LayoutRequestNotificationService;
use App\Services\ImageCompressionService;
use App\Jobs\CompressImageJob;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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
    public $tanning_ledge = 'No';
    public $tanning_ledge_primary_location = '';
    public $tanning_ledge_secondary_location = '';
    public $skimmers = [];
    public $inlets = [];
    public $lights = [];
    public $ladders = [];
    public $layout_type = 'hydra';
    public $express_kit = false;
    public $request_id = null;

    protected $rules = [
        'cname' => 'required|string|max:255',
        'order' => 'required|string|max:255',
        'pool_shape' => 'required|string',
        'width_feet' => 'required|numeric|min:0',
        'width_inches' => 'nullable|numeric|min:0|max:11',
        'length_feet' => 'required|numeric|min:0',
        'length_inches' => 'nullable|numeric|min:0|max:11',
        'shallow_depth_feet' => 'required|numeric|min:0',
        'shallow_depth_inches' => 'nullable|numeric|min:0|max:11',
        'deep_depth_feet' => 'required|numeric|min:0',
        'deep_depth_inches' => 'nullable|numeric|min:0|max:11',
        'panel_line' => 'required|string',
        'dig_type' => 'required|string',
        'corners' => 'required|string',
        'corner_size' => 'nullable|string',
        'coping' => 'required|string',
        'deck_support' => 'required|string',
        'deck_support_quantity' => 'nullable|integer|min:1',
        'auto_cover' => 'nullable|string|in:Yes,No',
        'description' => 'nullable|string|max:5000',
        'attachments.*' => 'nullable|file|max:10240|mimes:jpeg,jpg,png,gif,bmp,webp,pdf,txt,csv,doc,docx,xls,xlsx', // 10MB max, secure file types only
        'steps' => 'nullable|array',
        'steps.*.material' => 'nullable|string',
        'steps.*.type' => 'nullable|string',
        'steps.*.primary_location' => 'nullable|string',
        'steps.*.secondary_location' => 'nullable|string',
        'benches' => 'nullable|array',
        'benches.*.material' => 'nullable|string',
        'benches.*.length' => 'nullable|numeric|min:0|max:100',
        'benches.*.primary_location' => 'nullable|string',
        'benches.*.secondary_location' => 'nullable|string',
        'tanning_ledge' => 'nullable|string|in:Yes,No',
        'tanning_ledge_primary_location' => 'nullable|string',
        'tanning_ledge_secondary_location' => 'nullable|string',
        'skimmers' => 'nullable|array',
        'skimmers.*.type' => 'nullable|string',
        'skimmers.*.primary_location' => 'nullable|string',
        'skimmers.*.secondary_location' => 'nullable|string',
        'inlets' => 'nullable|array',
        'inlets.*.primary_location' => 'nullable|string',
        'inlets.*.secondary_location' => 'nullable|string',
        'lights' => 'nullable|array',
        'lights.*.primary_location' => 'nullable|string',
        'lights.*.secondary_location' => 'nullable|string',
        'ladders' => 'nullable|array',
        'ladders.*.primary_location' => 'nullable|string',
        'ladders.*.secondary_location' => 'nullable|string',
        'layout_type' => 'required|string|in:hydra,drawing',
        'express_kit' => 'boolean',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $this->loadDraft($id);
        } else {
            // Set default values for new requests
            $this->pool_shape = 'Rectangle';
            $this->panel_line = 'Samson Steel 14 Gauge';
            $this->dig_type = 'Diving';
            $this->corners = '';
            $this->corner_size = '';
            $this->coping = 'Bullnose/Flex';
            $this->deck_support = 'none';
            $this->auto_cover = 'No';
        }
    }

    public function loadDraft($id)
    {
        $draft = LayoutRequest::where('id', $id)
            ->where('entered_by', Auth::id())
            ->where('is_draft', true)
            ->first();

        if (!$draft) {
            session()->flash('error', 'Draft not found or you do not have permission to edit it.');
            return redirect()->route('dashboard');
        }

        $this->request_id = $draft->id;
        $this->cname = $draft->customer;
        $this->order = $draft->order;
        $this->pool_shape = $draft->pool_shape;
        $this->width_feet = $draft->width_feet;
        $this->width_inches = $draft->width_inches;
        $this->length_feet = $draft->length_feet;
        $this->length_inches = $draft->length_inches;
        $this->shallow_depth_feet = $draft->shallow_depth_feet;
        $this->shallow_depth_inches = $draft->shallow_depth_inches;
        $this->deep_depth_feet = $draft->deep_depth_feet;
        $this->deep_depth_inches = $draft->deep_depth_inches;
        $this->panel_line = $draft->panel_line;
        $this->dig_type = $draft->dig_type;
        $this->corners = $draft->corners;
        $this->corner_size = $draft->corner_size;
        $this->coping = $draft->coping;
        $this->deck_support = $draft->deck_support;
        $this->deck_support_quantity = $draft->deck_support_quantity;
        $this->auto_cover = $draft->auto_cover;
        $this->description = $draft->description;
        $this->steps = $draft->steps ? json_decode($draft->steps, true) : [];
        $this->benches = $draft->benches ? json_decode($draft->benches, true) : [];
        $this->tanning_ledge = $draft->tanning_ledge;
        $this->tanning_ledge_primary_location = $draft->tanning_ledge_primary_location;
        $this->tanning_ledge_secondary_location = $draft->tanning_ledge_secondary_location;
        $this->skimmers = $draft->skimmers ? json_decode($draft->skimmers, true) : [];
        $this->inlets = $draft->inlets ? json_decode($draft->inlets, true) : [];
        $this->lights = $draft->lights ? json_decode($draft->lights, true) : [];
        $this->ladders = $draft->ladders ? json_decode($draft->ladders, true) : [];
        $this->layout_type = $draft->layout_type;
        $this->express_kit = $draft->express_kit;
    }

    public function saveDraft()
    {
        \Log::info('SaveDraft method called');

        $data = [
            'is_draft' => true,
            'status' => 'draft',
            'type' => 'layout',
            'pool_shape' => $this->pool_shape ?? '',
            'entered_by' => auth()->id(),
            'customer' => $this->cname ?? '',
            'order' => $this->order ?? '',
            'description' => $this->description ?? '',
            'width_feet' => $this->width_feet ?? null,
            'width_inches' => $this->width_inches ?: null,
            'length_feet' => $this->length_feet ?? null,
            'length_inches' => $this->length_inches ?: null,
            'shallow_depth_feet' => $this->shallow_depth_feet ?? null,
            'shallow_depth_inches' => $this->shallow_depth_inches ?: null,
            'deep_depth_feet' => $this->deep_depth_feet ?? null,
            'deep_depth_inches' => $this->deep_depth_inches ?: null,
            'panel_line' => $this->panel_line ?? '',
            'dig_type' => $this->dig_type ?? '',
            'corners' => $this->corners ?? '',
            'corner_size' => $this->corner_size ?? '',
            'coping' => $this->coping ?? '',
            'deck_support' => $this->deck_support ?? '',
            'deck_support_quantity' => $this->deck_support_quantity ?? null,
            'auto_cover' => $this->auto_cover ?? null,
            'steps' => !empty($this->steps) ? json_encode($this->steps) : null,
            'benches' => !empty($this->benches) ? json_encode($this->benches) : null,
            'tanning_ledge' => $this->tanning_ledge ?? 'No',
            'tanning_ledge_primary_location' => $this->tanning_ledge === 'Yes' ? $this->tanning_ledge_primary_location : null,
            'tanning_ledge_secondary_location' => $this->tanning_ledge === 'Yes' ? $this->tanning_ledge_secondary_location : null,
            'skimmers' => !empty($this->skimmers) ? json_encode($this->skimmers) : null,
            'inlets' => !empty($this->inlets) ? json_encode($this->inlets) : null,
            'lights' => !empty($this->lights) ? json_encode($this->lights) : null,
            'ladders' => !empty($this->ladders) ? json_encode($this->ladders) : null,
            'layout_type' => $this->layout_type ?? 'hydra',
            'express_kit' => $this->express_kit ?? false,
        ];

        \Log::info('Draft data prepared', ['userId' => auth()->id()]);

        if ($this->request_id) {
            // Update existing draft
            $draft = LayoutRequest::find($this->request_id);
            $draft->update($data);

            // handle file uploads with compression
            if (!empty($this->attachments)) {
                \Log::info('Processing file uploads for draft update', [
                    'files_count' => count($this->attachments),
                    'draft_id' => $draft->id
                ]);
                
                $compressionService = new ImageCompressionService();
                $paths = [];
                foreach ($this->attachments as $index => $attachment) {
                    $originalSize = $attachment->getSize();
                    $originalName = $attachment->getClientOriginalName();
                    
                    \Log::info('Processing file upload', [
                        'file_index' => $index,
                        'original_name' => $originalName,
                        'original_size' => $originalSize,
                        'original_size_formatted' => ImageCompressionService::formatFileSize($originalSize),
                        'mime_type' => $attachment->getMimeType()
                    ]);
                    
                    $storedPath = $compressionService->compressAndStore($attachment, 'attachments', 'public');
                    if ($storedPath) {
                        $paths[] = $storedPath;
                        \Log::info('File uploaded successfully', [
                            'original_name' => $originalName,
                            'stored_path' => $storedPath
                        ]);
                    } else {
                        \Log::error('Failed to upload file', [
                            'original_name' => $originalName,
                            'original_size' => $originalSize
                        ]);
                    }
                }

                if (!empty($paths)) {
                    $existingPaths = $draft->dwg ? json_decode($draft->dwg, true) : [];
                    $draft->dwg = json_encode(array_merge($existingPaths, $paths));
                    $draft->save();
                    \Log::info('Updated draft with new attachments', [
                        'draft_id' => $draft->id,
                        'new_files_count' => count($paths),
                        'total_files_count' => count(array_merge($existingPaths, $paths))
                    ]);
                }
            }

            session()->flash('message', 'Draft updated successfully!');
        } else {
            // Create new draft
            $draft = LayoutRequest::create($data);
            $this->request_id = $draft->id;

            // handle file uploads with compression
            if (!empty($this->attachments)) {
                \Log::info('Processing file uploads for new draft', [
                    'files_count' => count($this->attachments),
                    'draft_id' => $draft->id
                ]);
                
                $compressionService = new ImageCompressionService();
                $paths = [];
                foreach ($this->attachments as $index => $attachment) {
                    $originalSize = $attachment->getSize();
                    $originalName = $attachment->getClientOriginalName();
                    
                    \Log::info('Processing file upload', [
                        'file_index' => $index,
                        'original_name' => $originalName,
                        'original_size' => $originalSize,
                        'original_size_formatted' => ImageCompressionService::formatFileSize($originalSize),
                        'mime_type' => $attachment->getMimeType()
                    ]);
                    
                    $storedPath = $compressionService->compressAndStore($attachment, 'attachments', 'public');
                    if ($storedPath) {
                        $paths[] = $storedPath;
                        \Log::info('File uploaded successfully', [
                            'original_name' => $originalName,
                            'stored_path' => $storedPath
                        ]);
                    } else {
                        \Log::error('Failed to upload file', [
                            'original_name' => $originalName,
                            'original_size' => $originalSize
                        ]);
                    }
                }

                if (!empty($paths)) {
                    $draft->dwg = json_encode($paths);
                    $draft->save();
                    \Log::info('Saved new draft with attachments', [
                        'draft_id' => $draft->id,
                        'files_count' => count($paths)
                    ]);
                }
            }

            session()->flash('message', 'Draft saved successfully!');
        }

        // Clear attachments
        $this->attachments = [];
    }

    public function submitRequest()
    {
        try {
            // Create data for a regular open request - not a draft
            $data = [
                'is_draft' => false, // Not a draft
                'status' => 'open',  // Open status
                'type' => 'layout',
                'pool_shape' => $this->pool_shape ?? '',
                'entered_by' => auth()->id(),
                'customer' => $this->cname ?? '',
                'order' => $this->order ?? '',
                'description' => $this->description ?? '',
                'width_feet' => $this->width_feet ?? null,
                'width_inches' => $this->width_inches ?: '0',
                'length_feet' => $this->length_feet ?? null,
                'length_inches' => $this->length_inches ?: '0',
                'shallow_depth_feet' => $this->shallow_depth_feet ?? null,
                'shallow_depth_inches' => $this->shallow_depth_inches ?: '0',
                'deep_depth_feet' => $this->deep_depth_feet ?? null,
                'deep_depth_inches' => $this->deep_depth_inches ?: '0',
                'panel_line' => $this->panel_line ?? '',
                'dig_type' => $this->dig_type ?? '',
                'corners' => $this->corners ?? '',
                'corner_size' => $this->corner_size ?? '',
                'coping' => $this->coping ?? '',
                'deck_support' => $this->deck_support ?? '',
                'deck_support_quantity' => $this->deck_support_quantity ?? null,
                'auto_cover' => $this->auto_cover ?? null,
                'steps' => !empty($this->steps) ? json_encode($this->steps) : null,
                'benches' => !empty($this->benches) ? json_encode($this->benches) : null,
                'tanning_ledge' => $this->tanning_ledge ?? 'No',
                'tanning_ledge_primary_location' => $this->tanning_ledge === 'Yes' ? $this->tanning_ledge_primary_location : null,
                'tanning_ledge_secondary_location' => $this->tanning_ledge === 'Yes' ? $this->tanning_ledge_secondary_location : null,
                'skimmers' => !empty($this->skimmers) ? json_encode($this->skimmers) : null,
                'inlets' => !empty($this->inlets) ? json_encode($this->inlets) : null,
                'lights' => !empty($this->lights) ? json_encode($this->lights) : null,
                'ladders' => !empty($this->ladders) ? json_encode($this->ladders) : null,
                'layout_type' => $this->layout_type ?? 'hydra',
                'express_kit' => $this->express_kit ?? false,
            ];

            if ($this->request_id) {
                // Update existing draft to be a submitted request
                $request = LayoutRequest::find($this->request_id);
                // Set these fields directly to ensure they override any other values
                $request->is_draft = false;
                $request->status = 'open';
                $request->update($data);

                // handle file uploads with compression
                if (!empty($this->attachments)) {
                    \Log::info('Processing file uploads for request submission (update)', [
                        'files_count' => count($this->attachments),
                        'request_id' => $request->id
                    ]);
                    
                    $compressionService = new ImageCompressionService();
                    $paths = [];
                    foreach ($this->attachments as $index => $attachment) {
                        $originalSize = $attachment->getSize();
                        $originalName = $attachment->getClientOriginalName();
                        
                        \Log::info('Processing file upload', [
                            'file_index' => $index,
                            'original_name' => $originalName,
                            'original_size' => $originalSize,
                            'original_size_formatted' => ImageCompressionService::formatFileSize($originalSize),
                            'mime_type' => $attachment->getMimeType()
                        ]);
                        
                        $storedPath = $compressionService->compressAndStore($attachment, 'attachments', 'public');
                        if ($storedPath) {
                            $paths[] = $storedPath;
                            \Log::info('File uploaded successfully', [
                                'original_name' => $originalName,
                                'stored_path' => $storedPath
                            ]);
                        } else {
                            \Log::error('Failed to upload file', [
                                'original_name' => $originalName,
                                'original_size' => $originalSize
                            ]);
                        }
                    }

                    if (!empty($paths)) {
                        $existingPaths = $request->dwg ? json_decode($request->dwg, true) : [];
                        $request->dwg = json_encode(array_merge($existingPaths, $paths));
                        $request->save();
                        \Log::info('Updated request with new attachments', [
                            'request_id' => $request->id,
                            'new_files_count' => count($paths),
                            'total_files_count' => count(array_merge($existingPaths, $paths))
                        ]);
                    }
                }

                // Send notification to managers for submitted request (draft converted)
                $notificationService = new LayoutRequestNotificationService();
                $notificationService->notifyNewRequest($request);
            } else {
                // Create new request (not draft)
                $request = LayoutRequest::create($data);
                // Ensure these are explicitly set
                $request->is_draft = false;
                $request->status = 'open';
                $request->save();

                // handle file uploads with compression
                if (!empty($this->attachments)) {
                    \Log::info('Processing file uploads for new request submission', [
                        'files_count' => count($this->attachments),
                        'request_id' => $request->id
                    ]);
                    
                    $compressionService = new ImageCompressionService();
                    $paths = [];
                    foreach ($this->attachments as $index => $attachment) {
                        $originalSize = $attachment->getSize();
                        $originalName = $attachment->getClientOriginalName();
                        
                        \Log::info('Processing file upload', [
                            'file_index' => $index,
                            'original_name' => $originalName,
                            'original_size' => $originalSize,
                            'original_size_formatted' => ImageCompressionService::formatFileSize($originalSize),
                            'mime_type' => $attachment->getMimeType()
                        ]);
                        
                        $storedPath = $compressionService->compressAndStore($attachment, 'attachments', 'public');
                        if ($storedPath) {
                            $paths[] = $storedPath;
                            \Log::info('File uploaded successfully', [
                                'original_name' => $originalName,
                                'stored_path' => $storedPath
                            ]);
                        } else {
                            \Log::error('Failed to upload file', [
                                'original_name' => $originalName,
                                'original_size' => $originalSize
                            ]);
                        }
                    }

                    if (!empty($paths)) {
                        $request->dwg = json_encode($paths);
                        $request->save();
                        \Log::info('Saved new request with attachments', [
                            'request_id' => $request->id,
                            'files_count' => count($paths)
                        ]);
                    }
                }

                // Send notification to managers for new request
                $notificationService = new LayoutRequestNotificationService();
                $notificationService->notifyNewRequest($request);
            }

            $this->attachments = [];
            session()->flash('message', 'Request submitted successfully!');

            // Reset form fields
            $this->reset();
            $this->request_id = null;

            // Navigate to dashboard
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            session()->flash('error', 'Error submitting request: ' . $e->getMessage());
        }
    }

    public function testButton()
    {
        try {
            session()->flash('message', 'Test button clicked successfully!');
            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            session()->flash('error', 'Test failed: ' . $e->getMessage());
        }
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
