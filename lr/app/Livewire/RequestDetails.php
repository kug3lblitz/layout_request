<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\WithFileUploads;



use App\Models\User;

use App\Services\LayoutRequestNotificationService;

class RequestDetails extends Component
{
    use WithFileUploads;

    public $request;
    public $closeConfirmation = false;
    public $completedDrawing = null;
    public $drawingNumber = '';
    public $notificationEmails = '';
    public $reopenConfirmation = false;
    public $users;
    public $selectedUserId = null;
    public $assignUserConfirmation = false;

    // Rules are applied directly in the closeRequest method
    protected $rules = [];

    public function mount($id)
    {
        // Fetch the layout request by ID
        $this->request = LayoutRequest::findOrFail($id);
        
        // Fetch users for assignment dropdown (only if user is manager or admin)
        if (Auth::user()->isManager()) {
            $this->users = User::orderBy('name')->get();
            $this->selectedUserId = $this->request->claimed_by;
        }
    }

    public function confirmClose()
    {
        // Check if the request has been claimed
        if (!$this->request->claimed_by) {
            session()->flash('error', 'The request must be claimed before it can be closed.');
            return;
        }
        
        $this->closeConfirmation = true;
    }

    public function cancelClose()
    {
        $this->closeConfirmation = false;
        $this->completedDrawing = null;
        $this->drawingNumber = '';
        $this->notificationEmails = '';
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
        // Validate the completed drawing (must be PDF) and drawing number
        $this->validate([
            'completedDrawing' => 'required|file|mimes:pdf|max:10240',
            'drawingNumber' => 'required|string|max:255|regex:/^[a-zA-Z0-9\-_\s]+$/',
            'notificationEmails' => 'nullable|string',
        ]);

        try {
            // Store the completed drawing with custom name
            $fileName = preg_replace('/[^a-zA-Z0-9\-_\s]/', '', $this->drawingNumber);
            $fileName = preg_replace('/\s+/', '_', trim($fileName));
            $fileName = $fileName . '.pdf';
            
            // Debug logging for production troubleshooting
            \Log::info('RequestDetails::closeRequest - File naming debug', [
                'original_drawing_number' => $this->drawingNumber,
                'cleaned_filename' => $fileName,
                'uploaded_file_original_name' => $this->completedDrawing->getClientOriginalName(),
                'uploaded_file_size' => $this->completedDrawing->getSize(),
            ]);
            
            $drawingPath = $this->completedDrawing->storeAs('completed_drawings', $fileName, 'public');
            
            // Log the final storage path
            \Log::info('RequestDetails::closeRequest - Storage result', [
                'drawing_path' => $drawingPath,
                'full_storage_path' => storage_path('app/public/' . $drawingPath),
                'file_exists' => file_exists(storage_path('app/public/' . $drawingPath)),
            ]);
            
            // Update the layout request - simple approach to avoid constraints
            $oldStatus = $this->request->status;
            $this->request->status = 'closed';
            $this->request->closed_on = Carbon::now();
            
            // Store completed drawing separately from original attachments
            $this->request->completed_drawing = $drawingPath;
            
            $this->request->save();

            // Process additional notification emails
            $notificationService = new LayoutRequestNotificationService();
            $additionalEmails = $notificationService->parseEmailList($this->notificationEmails ?? '');
            
            // Send comprehensive notifications using the service
            $notificationService->notifyRequestClosed(
                $this->request,
                $drawingPath,
                Auth::user(),
                $additionalEmails,
                true
            );
            
            // Reset the form
            $this->closeConfirmation = false;
            $this->completedDrawing = null;
            $this->drawingNumber = '';
            $this->notificationEmails = '';
            
            // Fetch fresh data
            $this->request = LayoutRequest::findOrFail($this->request->id);
            
            session()->flash('message', 'Request has been closed and completed drawing has been sent to recipients.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error closing request: ' . $e->getMessage());
        }
    }
    
    public function reopenRequest()
    {
        // Update the layout request status
        $oldStatus = $this->request->status;
        $this->request->status = 'open';
        $this->request->closed_on = null;
        $this->request->save();
        
        // Send notifications
        $notificationService = new LayoutRequestNotificationService();
        $notificationService->notifyStatusChange(
            $this->request,
            'reopened',
            Auth::user(),
            $oldStatus,
            'open'
        );
        
        // Reset the confirmation modal
        $this->reopenConfirmation = false;
        
        // Fetch fresh data
        $this->request = LayoutRequest::findOrFail($this->request->id);
        
        session()->flash('message', 'Request has been reopened successfully.');
    }
    
    public function confirmAssignUser()
    {
        // Check authorization using policy
        if (!Auth::user()->can('assign', $this->request)) {
            session()->flash('error', 'You do not have permission to assign requests.');
            return;
        }
        
        $this->assignUserConfirmation = true;
    }
    
    public function cancelAssignUser()
    {
        $this->assignUserConfirmation = false;
    }
    
    public function assignUser()
    {
        // Check authorization using policy
        if (!Auth::user()->can('assign', $this->request)) {
            session()->flash('error', 'You do not have permission to assign requests.');
            return;
        }
        
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
        ]);
        
        // Get old and new assignees for notification
        $oldAssignee = $this->request->claimed_by ? User::find($this->request->claimed_by) : null;
        $newAssignee = User::find($this->selectedUserId);
        
        // Update the request with the new assigned user
        $this->request->claimed_by = $this->selectedUserId;
        $this->request->save();
        
        // Send notifications
        $notificationService = new LayoutRequestNotificationService();
        $notificationService->notifyStatusChange(
            $this->request,
            'assigned',
            Auth::user(),
            null,
            null,
            $oldAssignee,
            $newAssignee
        );
        
        // Reset the confirmation modal
        $this->assignUserConfirmation = false;
        
        // Fetch fresh data
        $this->request = LayoutRequest::findOrFail($this->request->id);
        
        session()->flash('message', 'Request has been assigned successfully.');
    }
    
    public function isManager()
    {
        return Auth::user() && Auth::user()->isManager();
    }

    // Pass Carbon to the view
    public function render()
    {
        // For reopening a request, we need to prepare default emails from the saved ones
        if ($this->request->notification_emails && empty($this->notificationEmails)) {
            $savedEmails = json_decode($this->request->notification_emails, true);
            if (is_array($savedEmails)) {
                // Filter out the request creator's email
                $enteredBy = User::find($this->request->entered_by);
                if ($enteredBy && $enteredBy->email) {
                    $savedEmails = array_filter($savedEmails, function($email) use ($enteredBy) {
                        return $email !== $enteredBy->email;
                    });
                }
                $this->notificationEmails = implode(', ', $savedEmails);
            }
        }
        
        return view('livewire.request-details', [
            'carbon' => new \Carbon\Carbon()
        ])->layout('layouts.app');
    }
}
