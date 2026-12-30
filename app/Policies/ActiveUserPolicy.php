<?php

namespace App\Policies;

use App\Models\User;

/**
 * Kebijakan dasar untuk seluruh pengurus yang akunnya aktif.
 */
abstract class ActiveUserPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_active ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ?object $model = null): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ?object $model = null): bool
    {
        return true;
    }
}
