<?php

namespace App\Policies;

use App\Models\Neighborhood;
use App\Models\User;

class NeighborhoodPolicy extends ActiveUserPolicy
{
    public function delete(User $user, Neighborhood $neighborhood): bool
    {
        return $user->is_active && ! $neighborhood->members()->withTrashed()->exists();
    }
}
