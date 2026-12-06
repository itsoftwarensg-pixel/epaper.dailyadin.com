<?php

namespace App\Policies;

use App\Models\Paper;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PaperPolicy
{
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Paper $paper): Response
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
}
