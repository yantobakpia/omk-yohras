<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy extends ActiveUserPolicy
{
    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->is_active;
    }
}
