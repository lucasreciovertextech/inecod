<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Study;
use App\Models\User;

final class StudyPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, Study $study): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function update(User $user, Study $study): bool
    {
        return $this->isStaff($user);
    }

    public function delete(User $user, Study $study): bool
    {
        return $this->isAdmin($user) || $this->isSecretary($user);
    }
}
