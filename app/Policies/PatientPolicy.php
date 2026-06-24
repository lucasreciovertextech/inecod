<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

final class PatientPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, Patient $patient): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user) || $this->isSecretary($user);
    }

    public function update(User $user, Patient $patient): bool
    {
        return $this->isAdmin($user) || $this->isSecretary($user);
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $this->isAdmin($user);
    }
}
