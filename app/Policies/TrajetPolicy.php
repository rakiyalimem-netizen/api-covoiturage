<?php

namespace App\Policies;

use App\Models\Trajet;
use App\Models\User;

class TrajetPolicy
{
    public function update(User $user, Trajet $trajet): bool
    {
        return $user->id === $trajet->user_id;
    }

    public function delete(User $user, Trajet $trajet): bool
    {
        return $user->id === $trajet->user_id;
    }
}
