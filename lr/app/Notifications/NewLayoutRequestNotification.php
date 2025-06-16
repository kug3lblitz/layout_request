<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\LayoutRequest;

class NewLayoutRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public LayoutRequest $layoutRequest)
    {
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
        $enteredBy = $this->layoutRequest->enteredBy->name ?? 'Unknown';
        $shape = $this->layoutRequest->pool_shape ?: $this->layoutRequest->type;
        $dimensions = "{$this->layoutRequest->width_feet}' x {$this->layoutRequest->length_feet}'";
        
        $message = (new MailMessage)
            ->subject("New Layout Request #{$requestId} - {$customer}")
            ->greeting("Hello!")
            ->line("A new layout request has been submitted and requires attention.")
            ->line("**Customer:** {$customer}")
            ->line("**Pool Shape:** {$shape}")
            ->line("**Dimensions:** {$dimensions}")
            ->line("**Entered By:** {$enteredBy}");

        if ($this->layoutRequest->express_kit) {
            $message->line("**🚨 EXPRESS KIT REQUEST 🚨**")
                   ->line("This is an express request that requires priority handling.");
        }

        if ($this->layoutRequest->description) {
            $message->line("**Description:** " . $this->layoutRequest->description);
        }

        return $message->action('View and Claim Request', route('request-details', $requestId))
                      ->line("Please review and claim this request if you will be handling it.");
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
            'entered_by' => $this->layoutRequest->entered_by,
            'express_kit' => $this->layoutRequest->express_kit,
            'created_at' => $this->layoutRequest->created_at,
        ];
    }
}