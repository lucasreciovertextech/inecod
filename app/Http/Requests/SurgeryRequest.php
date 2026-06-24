<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SurgeryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $surgery = $this->route('surgery');

        return $surgery
            ? ($this->user()?->can('update', $surgery) ?? false)
            : ($this->user()?->can('create', \App\Models\Surgery::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'preop_diagnosis' => ['nullable', 'string'],
            'surgery_date' => ['nullable', 'date'],
            'protocol' => ['nullable', 'string'],
            'postop_complications' => ['nullable', 'string'],
            'complications' => ['nullable', 'string'],
            'evolution' => ['nullable', 'string'],
        ];
    }
}
