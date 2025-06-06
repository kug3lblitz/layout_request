<?php

namespace App\Listeners;

use App\Events\CommentAdded;
use App\Services\LayoutRequestNotificationService;
use App\Models\LayoutRequest;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CommentAddedListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommentAdded $event): void
    {
        $comment = $event->comment;
        $layoutRequest = LayoutRequest::find($comment->layout_request_id);
        $commentAuthor = User::find($comment->user_id);

        if (!$layoutRequest || !$commentAuthor) {
            return;
        }

        // Get additional notification emails from the layout request
        $notificationService = new LayoutRequestNotificationService();
        $additionalEmails = $notificationService->getDefaultNotificationEmails($layoutRequest);

        // Send comment notifications
        $notificationService->notifyNewComment(
            $layoutRequest,
            $comment,
            $commentAuthor,
            $additionalEmails
        );
    }
}