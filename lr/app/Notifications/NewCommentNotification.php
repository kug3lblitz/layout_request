<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\LayoutRequest;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public LayoutRequest $layoutRequest,
        public Comment $comment,
        public User $commentAuthor
    ) {
        // Add delay to prevent spam - delay by 10 minutes to allow for comment batching
        $this->delay(now()->addMinutes(10));
    }

    /**
     * Determine if the notification should be sent.
     * This provides spam prevention by checking if we've already sent
     * a notification for this request in the last 10 minutes.
     */
    public function shouldSend(object $notifiable): bool
    {
        // Get a unique identifier for the notifiable
        $notifiableId = $notifiable->id ?? $notifiable->routes['mail'] ?? 'anonymous';
        $cacheKey = "comment_notification_sent_{$this->layoutRequest->id}_{$notifiableId}";

        // Check if we've sent a notification in the last 10 minutes
        if (Cache::has($cacheKey)) {
            return false;
        }

        // Set cache for 10 minutes to prevent spam
        Cache::put($cacheKey, true, now()->addMinutes(10));

        return true;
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
        $authorName = $this->commentAuthor->name;
        $commentText = $this->comment->comment;

        // Truncate long comments for email
        if (strlen($commentText) > 200) {
            $commentText = substr($commentText, 0, 200) . '...';
        }

        $message = (new MailMessage)
            ->subject("New Comment on Layout Request #{$requestId} - {$customer}")
            ->greeting("Hello!")
            ->line("A new comment has been added to Layout Request #{$requestId} for {$customer}.")
            ->line("**Comment by:** {$authorName}")
            ->line("**Comment:**")
            ->line($commentText);

        // Check if there are recent comments to mention batching
        $recentCommentsCount = $this->layoutRequest->comments()
            ->where('created_at', '>=', now()->subMinutes(10))
            ->count();

        if ($recentCommentsCount > 1) {
            $message->line("*Note: There have been {$recentCommentsCount} comments in the last 10 minutes. Please check the request for all updates.*");
        }

        return $message->action('View Full Request and Comments', route('request-details', $requestId))
                      ->line("You're receiving this because you are involved with this layout request.");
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
            'comment_id' => $this->comment->id,
            'customer' => $this->layoutRequest->customer,
            'comment_author' => $this->commentAuthor->id,
            'comment_excerpt' => substr($this->comment->comment, 0, 100),
            'commented_at' => $this->comment->created_at,
        ];
    }
}
