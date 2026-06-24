<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

abstract class BasePolicy
{
    protected function isAdmin(User $user): bool
    {
        return $user->isAdmin();
    }

    protected function isSecretary(User $user): bool
    {
        return $user->isSecretary();
    }

    protected function isDoctor(User $user): bool
    {
        return $user->isDoctor();
    }

    protected function isStaff(User $user): bool
    {
        return $user->isStaff();
    }
}
