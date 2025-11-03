<?php

namespace App\Policies;

use App\Models\FavoriteList;
use App\Models\User;

class FavoriteListPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id || !$favoriteList->is_private;
    }

    public function create(User $user): bool
    {
        return $user->isClient();
    }

    public function update(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id;
    }

    public function delete(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id;
    }

    public function restore(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id;
    }

    public function forceDelete(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id;
    }

    public function addHaircut(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id;
    }

    public function removeHaircut(User $user, FavoriteList $favoriteList): bool
    {
        return $user->id === $favoriteList->user_id;
    }
}