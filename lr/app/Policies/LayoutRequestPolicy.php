<?php

namespace App\Policies;

use App\Models\LayoutRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LayoutRequestPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the layout request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\LayoutRequest  $layoutRequest
     * @return bool
     */
    public function view(User $user, LayoutRequest $layoutRequest)
    {
        // If not a draft, anyone can view it
        if (!$layoutRequest->is_draft) {
            return true;
        }

        // Managers and admins can view all drafts
        if ($user->isManager()) {
            return true;
        }

        // Creator and assigned user can view their drafts
        return $user->id === $layoutRequest->entered_by || $user->id === $layoutRequest->claimed_by;
    }

    /**
     * Determine whether the user can create layout requests.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user)
    {
        return true; // All authenticated users can create layout requests
    }

    /**
     * Determine whether the user can update the layout request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\LayoutRequest  $layoutRequest
     * @return bool
     */
    public function update(User $user, LayoutRequest $layoutRequest)
    {
        // If it's a draft, only creator, assigned person, or managers can update
        if ($layoutRequest->is_draft) {
            return $user->id === $layoutRequest->entered_by || 
                   $user->id === $layoutRequest->claimed_by || 
                   $user->isManager();
        }

        // If not a draft but claimed, only the person who claimed it or managers can update
        if ($layoutRequest->claimed_by) {
            return $user->id === $layoutRequest->claimed_by || $user->isManager();
        }

        // If not claimed and not a draft, anyone can update
        return true;
    }

    /**
     * Determine whether the user can delete the layout request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\LayoutRequest  $layoutRequest
     * @return bool
     */
    public function delete(User $user, LayoutRequest $layoutRequest)
    {
        // Only managers can delete requests
        return $user->isManager();
    }

    /**
     * Determine whether the user can claim the layout request.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\LayoutRequest  $layoutRequest
     * @return bool
     */
    public function claim(User $user, LayoutRequest $layoutRequest)
    {
        // Cannot claim if already claimed
        if ($layoutRequest->claimed_by) {
            return false;
        }

        // Cannot claim if it's a draft and user is not the creator or a manager
        if ($layoutRequest->is_draft) {
            return $user->id === $layoutRequest->entered_by || $user->isManager();
        }

        // Otherwise, any authenticated user can claim
        return true;
    }

    /**
     * Determine whether the user can assign the layout request to another user.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\LayoutRequest  $layoutRequest
     * @return bool
     */
    public function assign(User $user, LayoutRequest $layoutRequest)
    {
        // Only managers and admins can assign requests
        return $user->isManager();
    }
}