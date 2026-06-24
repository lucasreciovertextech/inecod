<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

final class AppointmentPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, Appointment $appointment): bool
    {
        if ($this->isAdmin($user) || $this->isSecretary($user)) {
            return true;
        }

        return $this->isDoctor($user) && $appointment->doctor_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($appointment->is_legacy) {
            return false;
        }

        if ($this->isAdmin($user) || $this->isSecretary($user)) {
            return true;
        }

        return $this->isDoctor($user) && $appointment->doctor_id === $user->id;
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $this->isAdmin($user) && ! $appointment->is_legacy;
    }
}
