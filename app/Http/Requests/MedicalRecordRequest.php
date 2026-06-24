<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        $record = $this->route('medical_record');

        return $record
            ? ($this->user()?->can('update', $record) ?? false)
            : ($this->user()?->can('create', \App\Models\MedicalRecord::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'clinical_record' => ['nullable', 'string'],
            'surgical_record' => ['nullable', 'string'],
            'allergic_record' => ['nullable', 'string'],
            'consult_reason' => ['nullable', 'string'],
            'current_disease' => ['nullable', 'string'],
            'presumptive_diagnosis' => ['nullable', 'string'],
            'treatment' => ['nullable', 'string'],
            'postops' => ['nullable', 'string'],
            'preops' => ['nullable', 'string'],
            'medication' => ['nullable', 'string'],
            'main_doctor' => ['nullable', 'string', 'max:255'],
            'inecod_admision_doctor' => ['nullable', 'string', 'max:255'],
        ];
    }
}
