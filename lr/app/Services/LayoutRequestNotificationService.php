<?php

namespace App\Services;

use App\Models\LayoutRequest;
use App\Models\User;
use App\Models\Comment;
use App\Notifications\NewLayoutRequestNotification;
use App\Notifications\LayoutRequestStatusUpdateNotification;
use App\Notifications\NewCommentNotification;
use App\Notifications\CompletedDrawingNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Collection;

class LayoutRequestNotificationService
{
    /**
     * Send notification for new layout request to all managers
     */
    public function notifyNewRequest(LayoutRequest $layoutRequest): void
    {
        $managers = User::where('role', 'manager')
                       ->orWhere('role', 'admin')
                       ->get();

        foreach ($managers as $manager) {
            $manager->notify(new NewLayoutRequestNotification($layoutRequest));
        }
    }

    /**
     * Send notification when request status changes
     */
    public function notifyStatusChange(
        LayoutRequest $layoutRequest,
        string $updateType,
        User $updatedBy,
        ?string $oldStatus = null,
        ?string $newStatus = null,
        ?User $oldAssignee = null,
        ?User $newAssignee = null,
        array $additionalEmails = []
    ): void {
        $recipients = $this->getStakeholders($layoutRequest);
        
        // Add additional emails if provided
        if (!empty($additionalEmails)) {
            foreach ($additionalEmails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    // Send to email addresses that aren't registered users
                    Notification::route('mail', $email)
                        ->notify(new LayoutRequestStatusUpdateNotification(
                            $layoutRequest,
                            $updateType,
                            $updatedBy,
                            $oldStatus,
                            $newStatus,
                            $oldAssignee,
                            $newAssignee
                        ));
                }
            }
        }

        // Send to registered users (excluding the person who made the update)
        $recipients = $recipients->filter(function ($user) use ($updatedBy) {
            return $user->id !== $updatedBy->id;
        });

        foreach ($recipients as $recipient) {
            $recipient->notify(new LayoutRequestStatusUpdateNotification(
                $layoutRequest,
                $updateType,
                $updatedBy,
                $oldStatus,
                $newStatus,
                $oldAssignee,
                $newAssignee
            ));
        }
    }

    /**
     * Send notification for new comments
     */
    public function notifyNewComment(
        LayoutRequest $layoutRequest,
        Comment $comment,
        User $commentAuthor,
        array $additionalEmails = []
    ): void {
        $recipients = $this->getStakeholders($layoutRequest);

        // Add additional emails if provided
        if (!empty($additionalEmails)) {
            foreach ($additionalEmails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Notification::route('mail', $email)
                        ->notify(new NewCommentNotification(
                            $layoutRequest,
                            $comment,
                            $commentAuthor
                        ));
                }
            }
        }

        // Send to registered users (excluding the comment author)
        $recipients = $recipients->filter(function ($user) use ($commentAuthor) {
            return $user->id !== $commentAuthor->id;
        });

        foreach ($recipients as $recipient) {
            $recipient->notify(new NewCommentNotification(
                $layoutRequest,
                $comment,
                $commentAuthor
            ));
        }
    }

    /**
     * Send notification when request is closed with completed drawing
     */
    public function notifyRequestClosed(
        LayoutRequest $layoutRequest,
        string $drawingPath,
        User $closedBy,
        array $additionalEmails = [],
        bool $isStoredInPublicDisk = true
    ): void {
        $recipients = $this->getStakeholders($layoutRequest);
        
        // Always include the person who entered the request
        $enteredBy = User::find($layoutRequest->entered_by);
        if ($enteredBy) {
            $recipients = $recipients->push($enteredBy);
        }

        // Remove duplicates
        $recipients = $recipients->unique('id');

        // Add additional emails if provided
        if (!empty($additionalEmails)) {
            foreach ($additionalEmails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Notification::route('mail', $email)
                        ->notify(new CompletedDrawingNotification(
                            $layoutRequest,
                            $drawingPath,
                            $isStoredInPublicDisk
                        ));
                }
            }
        }

        // Send to registered users
        foreach ($recipients as $recipient) {
            $recipient->notify(new CompletedDrawingNotification(
                $layoutRequest,
                $drawingPath,
                $isStoredInPublicDisk
            ));
        }

        // Also send status update notification
        $this->notifyStatusChange(
            $layoutRequest,
            'closed',
            $closedBy,
            'open',
            'closed',
            null,
            null,
            $additionalEmails
        );
    }

    /**
     * Get all stakeholders for a layout request
     * This includes: creator, assignee, and managers
     */
    protected function getStakeholders(LayoutRequest $layoutRequest): Collection
    {
        $stakeholders = collect();

        // Add the person who created the request
        if ($layoutRequest->entered_by) {
            $creator = User::find($layoutRequest->entered_by);
            if ($creator) {
                $stakeholders->push($creator);
            }
        }

        // Add the person assigned to the request
        if ($layoutRequest->claimed_by) {
            $assignee = User::find($layoutRequest->claimed_by);
            if ($assignee) {
                $stakeholders->push($assignee);
            }
        }

        // Add all managers and admins for important updates
        $managers = User::where('role', 'manager')
                       ->orWhere('role', 'admin')
                       ->get();
        
        foreach ($managers as $manager) {
            $stakeholders->push($manager);
        }

        // Remove duplicates and return
        return $stakeholders->unique('id');
    }

    /**
     * Parse email list from string (comma-separated)
     */
    public function parseEmailList(string $emailString): array
    {
        if (empty($emailString)) {
            return [];
        }

        $emails = explode(',', $emailString);
        $validEmails = [];

        foreach ($emails as $email) {
            $email = trim($email);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $validEmails[] = $email;
            }
        }

        return $validEmails;
    }

    /**
     * Get default notification emails for a request
     * This excludes the person who created the request to avoid duplicate notifications
     */
    public function getDefaultNotificationEmails(LayoutRequest $layoutRequest): array
    {
        $emails = [];
        
        // Get saved notification emails if they exist
        if ($layoutRequest->notification_emails) {
            $savedEmails = json_decode($layoutRequest->notification_emails, true);
            if (is_array($savedEmails)) {
                $emails = array_merge($emails, $savedEmails);
            }
        }

        // Remove the creator's email to avoid duplicates
        $enteredBy = User::find($layoutRequest->entered_by);
        if ($enteredBy && $enteredBy->email) {
            $emails = array_filter($emails, function($email) use ($enteredBy) {
                return $email !== $enteredBy->email;
            });
        }

        return array_unique($emails);
    }
}