<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\LayoutRequest;
use App\Models\User;

class LayoutRequestStatusUpdateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public LayoutRequest $layoutRequest,
        public string $updateType,
        public User $updatedBy,
        public ?string $oldStatus = null,
        public ?string $newStatus = null,
        public ?User $oldAssignee = null,
        public ?User $newAssignee = null
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $requestId = $this->layoutRequest->id;
        $customer = $this->layoutRequest->customer;
        $updatedByName = $this->updatedBy->name;
        
        $subject = "Layout Request #{$requestId} - ";
        $updateMessage = "";

        switch ($this->updateType) {
            case 'status_changed':
                $subject .= "Status Updated";
                $updateMessage = "The status has been changed from '{$this->oldStatus}' to '{$this->newStatus}' by {$updatedByName}.";
                break;
            case 'assigned':
                $subject .= "Assignment Updated";
                if ($this->oldAssignee) {
                    $updateMessage = "The request has been reassigned from {$this->oldAssignee->name} to {$this->newAssignee->name} by {$updatedByName}.";
                } else {
                    $updateMessage = "The request has been assigned to {$this->newAssignee->name} by {$updatedByName}.";
                }
                break;
            case 'claimed':
                $subject .= "Request Claimed";
                $updateMessage = "The request has been claimed by {$updatedByName}.";
                break;
            case 'reopened':
                $subject .= "Request Reopened";
                $updateMessage = "The request has been reopened by {$updatedByName}.";
                break;
            case 'closed':
                $subject .= "Request Completed";
                $updateMessage = "The request has been completed and closed by {$updatedByName}.";
                break;
            default:
                $subject .= "Updated";
                $updateMessage = "The request has been updated by {$updatedByName}.";
        }

        $message = (new MailMessage)
            ->subject($subject)
            ->greeting("Hello!")
            ->line("Layout Request #{$requestId} for {$customer} has been updated.")
            ->line($updateMessage);

        if ($this->updateType === 'closed') {
            $message->line("A completed drawing should be attached or will be sent separately.");
        }

        return $message->action('View Request Details', route('request-details', $requestId))
                      ->line("Thank you for using our layout request system.");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'layout_request_id' => $this->layoutRequest->id,
            'customer' => $this->layoutRequest->customer,
            'update_type' => $this->updateType,
            'updated_by' => $this->updatedBy->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'old_assignee' => $this->oldAssignee?->id,
            'new_assignee' => $this->newAssignee?->id,
            'updated_at' => now(),
        ];
    }
}