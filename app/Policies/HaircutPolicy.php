<?php

namespace App\Policies;

use App\Models\Haircut;
use App\Models\User;

class HaircutPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Haircut $haircut): bool
    {
        return $haircut->is_published || $user->id === $haircut->admin_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Haircut $haircut): bool
    {
        return $user->id === $haircut->admin_id && $user->isAdmin();
    }

    public function delete(User $user, Haircut $haircut): bool
    {
        return $user->id === $haircut->admin_id && $user->isAdmin();
    }

    public function restore(User $user, Haircut $haircut): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Haircut $haircut): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user, Haircut $haircut): bool
    {
        return $user->id === $haircut->admin_id && $user->isAdmin();
    }
}