<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Surgery;
use App\Models\User;

final class SurgeryPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, Surgery $surgery): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function update(User $user, Surgery $surgery): bool
    {
        return $this->isStaff($user);
    }

    public function delete(User $user, Surgery $surgery): bool
    {
        return $this->isAdmin($user);
    }
}
