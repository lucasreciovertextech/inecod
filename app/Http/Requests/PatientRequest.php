<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Patient::class) ?? false;
    }

    protected function baseRules(): array
    {
        $patientId = $this->route('patient')?->id;

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'dni' => ['required', 'integer', Rule::unique('patients', 'dni')->ignore($patientId)],
            'document_type_id' => ['nullable', 'exists:document_types,id'],
            'phone' => ['nullable', 'string', 'max:255'],
            'cell_phone' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'email' => ['nullable', 'email', 'max:255'],
            'sex' => ['nullable', 'string', 'max:255'],
            'marital_status_id' => ['nullable', 'exists:marital_statuses,id'],
            'medical_insurance_id' => ['nullable', 'exists:medical_insurances,id'],
            'medical_insurance_number' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'ocupation' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'nombre',
            'last_name' => 'apellido',
            'dni' => 'DNI',
            'medical_insurance_id' => 'obra social',
        ];
    }
}
