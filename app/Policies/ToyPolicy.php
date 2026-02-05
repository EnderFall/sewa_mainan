<?php

namespace App\Policies;

use App\Models\Toy;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ToyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All users can browse toys
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Toy $toy): bool
    {
        return true; // All users can view toy details
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'superadmin']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Toy $toy): bool
    {
        return $user->hasRole(['admin', 'superadmin', 'staff']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Toy $toy): bool
    {
        return $user->hasRole(['admin', 'superadmin']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Toy $toy): bool
    {
        return $user->hasRole(['admin', 'superadmin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Toy $toy): bool
    {
        return $user->hasRole('superadmin');
    }
}
