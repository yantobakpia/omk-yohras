<?php

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;

class GalleryPolicy extends ActiveUserPolicy
{
    public function delete(User $user, Gallery $gallery): bool
    {
        return $user->is_active;
    }
}
