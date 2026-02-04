<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserSubscriptionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, UserSubscription $userSubscription): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, UserSubscription $userSubscription): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, UserSubscription $userSubscription): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, UserSubscription $userSubscription): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, UserSubscription $userSubscription): bool
    {
        return $user->isAdmin();
    }
}
