<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->isMethod('POST')) {
            return $this->user()?->can('create', User::class) ?? false;
        }

        $doctor = $this->route('doctor');

        return $doctor instanceof User
            && ($this->user()?->can('update', $doctor) ?? false);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'specialty_id' => ['nullable', 'exists:specialties,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'shift_time' => ['required', 'integer', 'min:5', 'max:120'],
            'phone' => ['nullable', 'string', 'max:255'],
            'cell_phone' => ['nullable', 'string', 'max:255'],
            'consult_price' => ['nullable', 'numeric', 'min:0'],
            'working_days' => ['nullable', 'array'],
            'working_days.*.day_of_week' => ['required', 'integer', 'between:1,5'],
            'working_days.*.start_time' => ['required', 'date_format:H:i'],
            'working_days.*.end_time' => ['required', 'date_format:H:i'],
        ];
    }
}
