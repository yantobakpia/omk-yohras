<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy extends ActiveUserPolicy
{
    public function delete(User $user, News $news): bool
    {
        return $user->is_active;
    }
}
