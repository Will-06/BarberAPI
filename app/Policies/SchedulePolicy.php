<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;

class SchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Schedule $schedule): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin() && $user->id === $schedule->admin_id;
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin() && $user->id === $schedule->admin_id;
    }

    public function restore(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin();
    }

    public function activate(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin();
    }

    public function deactivate(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin();
    }
}