<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\LayoutRequest;

class CompletedDrawingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public LayoutRequest $layoutRequest,
        public string $drawingPath,
        public bool $isStoredInPublicDisk = true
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
        $orderNumber = $this->layoutRequest->order_number;
        $customer = $this->layoutRequest->customer;
        
        return (new MailMessage)
            ->subject("Layout Request #{$requestId} (Order #{$orderNumber}) - Completed Drawing")
            ->greeting("Hello!")
            ->line("The layout request for {$customer} has been completed and closed.")
            ->line("Please find the completed drawing attached to this email.")
            ->action('View Request Details', route('request-details', $requestId))
            ->line("Thank you for using our layout request system.")
            ->attach($this->isStoredInPublicDisk ? storage_path('app/public/' . $this->drawingPath) : storage_path('app/' . $this->drawingPath), [
                'as' => basename($this->drawingPath),
                'mime' => 'application/pdf',
            ]);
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
            'drawing_path' => $this->drawingPath,
            'closed_on' => $this->layoutRequest->closed_on,
            'closed_by' => $this->layoutRequest->claimed_by
        ];
    }
}
