<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

final class MedicalRecordPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, MedicalRecord $record): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function update(User $user, MedicalRecord $record): bool
    {
        return $this->isAdmin($user) || $this->isSecretary($user) || $this->isDoctor($user);
    }

    public function delete(User $user, MedicalRecord $record): bool
    {
        return $this->isAdmin($user);
    }
}
