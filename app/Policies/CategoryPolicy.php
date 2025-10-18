<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    protected $user;

    /**
     * Determine whether the user can create models.
     */
    public function is_admin(User $user): bool
    {
        return $user->role === 'admin';
    }

}
