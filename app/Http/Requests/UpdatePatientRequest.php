<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdatePatientRequest extends PatientRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('patient')) ?? false;
    }

    public function rules(): array
    {
        return $this->baseRules();
    }
}
