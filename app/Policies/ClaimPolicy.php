<?php

namespace App\Policies;

use App\Models\Claim;
use App\Models\User;
class ClaimPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Claim $claim): bool
    {
        return $claim->claimed_by_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Claim $claim): bool
    {
        return $claim->claimed_by_user_id === $user->id;
    }

    public function delete(User $user, Claim $claim): bool
    {
        return $claim->claimed_by_user_id === $user->id;
    }

    public function restore(User $user, Claim $claim): bool
    {
        return $claim->claimed_by_user_id === $user->id;
    }

    public function forceDelete(User $user, Claim $claim): bool
    {
        return $claim->claimed_by_user_id === $user->id;
    }

}
