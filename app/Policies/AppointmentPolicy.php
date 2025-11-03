<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isClient();
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        
        return $user->id === $appointment->user_id && $appointment->isPending();
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->user_id || $user->isAdmin();
    }

    public function restore(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    public function approve(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    public function reject(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    public function admin(User $user): bool
    {
        return $user->isAdmin();
    }
}