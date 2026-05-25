<?php

namespace App\Policies;

use App\Models\FoundItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FoundItemPolicy
{
    /**
     * Determine whether the user can view any models.
     */
public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, FoundItem $foundItem): bool
    {
        return $foundItem->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, FoundItem $foundItem): bool
    {
        return $foundItem->user_id === $user->id;
    }

    public function delete(User $user, FoundItem $foundItem): bool
    {
        return $foundItem->user_id === $user->id;
    }

    public function restore(User $user, FoundItem $foundItem): bool
    {
        return $foundItem->user_id === $user->id;
    }

    public function forceDelete(User $user, FoundItem $foundItem): bool
    {
        return $foundItem->user_id === $user->id;
    }

}
