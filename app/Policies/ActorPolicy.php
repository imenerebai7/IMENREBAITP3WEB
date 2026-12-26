<?php

namespace App\Policies;

use App\Enumerations\Roles;
use App\Models\User;

class ActorPolicy
{
    public function create(User $user): bool
    {
        return $user->role_id === Roles::ADMIN->value;
    }
}