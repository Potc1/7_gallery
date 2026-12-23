<?php

namespace App\Policies;

use App\Models\Picture;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PicturePolicy
{
    /**
     * Determine whether the user can view any pictures.
     */
    public function viewAny(User $user): bool
    {
        return true; // Authenticated users can view their own pictures
    }

    /**
     * Determine whether the user can view the picture.
     */
    public function view(User $user, Picture $picture): bool
    {
        // User can view if it's their picture, or if it's public, or if they're admin
        return $user->id === $picture->user_id
            || $picture->visibility === 'public'
            || $user->isAdmin();
    }

    /**
     * Determine whether the user can create pictures.
     */
    public function create(User $user): bool
    {
        return $user->isActive(); // Only active users can upload
    }

    /**
     * Determine whether the user can update the picture.
     */
    public function update(User $user, Picture $picture): bool
    {
        // Owner or admin can update
        return $user->id === $picture->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the picture.
     */
    public function delete(User $user, Picture $picture): bool
    {
        // Owner or admin can delete
        return $user->id === $picture->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Picture $picture): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Picture $picture): bool
    {
        return $user->isAdmin();
    }
}
