<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $study = $this->route('study');

        return $study
            ? ($this->user()?->can('update', $study) ?? false)
            : ($this->user()?->can('create', \App\Models\Study::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'practice_id' => ['nullable', 'exists:practices,id'],
            'date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240'],
        ];
    }
}
