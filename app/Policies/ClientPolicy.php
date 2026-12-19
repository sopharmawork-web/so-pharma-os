<?php

namespace App\Policies;

use App\Models\User;

class ClientPolicy
{
    public function view(User $user): bool
    {
        return $user->active && ($user->role === 'ceo' || $user->department_id !== null);
    }

    public function manage(User $user): bool
    {
        return $user->active && $user->role === 'ceo';
    }
}
