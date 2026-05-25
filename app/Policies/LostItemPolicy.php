<?php

namespace App\Policies;

use App\Models\LostItem;
use App\Models\User;

class LostItemPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, LostItem $lostItem): bool
    {
        return $lostItem->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, LostItem $lostItem): bool
    {
        return $lostItem->user_id === $user->id;
    }

    public function delete(User $user, LostItem $lostItem): bool
    {
        return $lostItem->user_id === $user->id;
    }

    public function restore(User $user, LostItem $lostItem): bool
    {
        return $lostItem->user_id === $user->id;
    }

    public function forceDelete(User $user, LostItem $lostItem): bool
    {
        return $lostItem->user_id === $user->id;
    }
}

