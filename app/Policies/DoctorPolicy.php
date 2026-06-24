<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

final class DoctorPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, User $doctor): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user) || $this->isDoctor($user);
    }

    public function update(User $user, User $doctor): bool
    {
        return $this->isAdmin($user) || $this->isDoctor($user);
    }
}
