<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StorePatientRequest extends PatientRequest
{
    public function rules(): array
    {
        return $this->baseRules();
    }
}
