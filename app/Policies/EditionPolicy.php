<?php

namespace App\Policies;

use App\Models\Edition;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EditionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Edition $edition): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Edition $edition): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Edition $edition): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Edition $edition): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }
}
