<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends ActiveUserPolicy
{
    public function delete(User $user, User $model): bool
    {
        return $user->is_active && $user->getKey() !== $model->getKey();
    }
}
