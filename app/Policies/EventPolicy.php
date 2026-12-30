<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy extends ActiveUserPolicy
{
    public function delete(User $user, Event $event): bool
    {
        return $user->is_active;
    }
}
