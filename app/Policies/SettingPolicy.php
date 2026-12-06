<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class SettingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): Response
    {
        return $user->role_type == 1 ? Response::allow() : Response::deny('You are not allowed to do this action.');
    }
}
