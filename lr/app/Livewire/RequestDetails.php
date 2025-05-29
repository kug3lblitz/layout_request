<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LayoutRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use App\Notifications\CompletedDrawingNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Illuminate\Support\Collection;

class RequestDetails extends Component
{
    use WithFileUploads;

    public $request;
    public $closeConfirmation = false;
    public $completedDrawing = null;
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
        // Validate the completed drawing (must be PDF)
        $this->validate([
            'completedDrawing' => 'required|file|mimes:pdf|max:10240',
            'notificationEmails' => 'nullable|string',
        ]);

        try {
            // Process notification emails
            $emailArray = [];
            if (!empty($this->notificationEmails)) {
                // Split emails by commas and sanitize
                $emails = explode(',', $this->notificationEmails);
                foreach ($emails as $email) {
                    $email = trim($email);
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $emailArray[] = $email;
                    }
                }
            }
            
            // Always add the request creator's email
            $enteredBy = User::find($this->request->entered_by);
            if ($enteredBy && $enteredBy->email) {
                $emailArray[] = $enteredBy->email;
            }
            
            // Remove duplicates
            $emailArray = array_unique($emailArray);
            
            // Store the completed drawing
            $drawingPath = $this->completedDrawing->store('completed_drawings', 'public');
            
            // Update the layout request - simple approach to avoid constraints
            $this->request->status = 'closed';
            $this->request->closed_on = Carbon::now();
            
            // Always store in the existing dwg field
            if ($this->request->dwg) {
                $dwgData = json_decode($this->request->dwg, true);
                if (!is_array($dwgData)) {
                    $dwgData = [];
                }
                $dwgData[] = $drawingPath;
                $this->request->dwg = json_encode($dwgData);
            } else {
                $this->request->dwg = json_encode([$drawingPath]);
            }
            
            $this->request->save();
        
            // Send notifications
            if (!empty($emailArray)) {
                foreach ($emailArray as $email) {
                    try {
                        Notification::route('mail', $email)
                            ->notify(new CompletedDrawingNotification(
                                $this->request, 
                                $drawingPath,
                                true // indicating that the file is stored in the public disk
                            ));
                    } catch (\Exception $e) {
                        // Log the error but continue with other emails
                        \Log::error("Failed to send notification to {$email}: " . $e->getMessage());
                    }
                }
            }
            
            // Reset the form
            $this->closeConfirmation = false;
            $this->completedDrawing = null;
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
        $this->request->status = 'open';
        $this->request->closed_on = null;
        $this->request->save();
        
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
        
        // Update the request with the new assigned user
        $this->request->claimed_by = $this->selectedUserId;
        $this->request->save();
        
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
