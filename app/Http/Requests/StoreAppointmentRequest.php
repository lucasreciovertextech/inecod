<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\AppointmentKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Appointment::class) ?? true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'exists:users,id'],
            'patient_id' => ['nullable', 'exists:patients,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_start_time' => ['required', 'date_format:H:i'],
            'appointment_end_time' => ['required', 'date_format:H:i', 'after:appointment_start_time'],
            'appointment_kind' => ['nullable', Rule::enum(AppointmentKind::class)],
            'particular' => ['nullable', 'boolean'],
            'medical_insurance_id' => ['nullable', 'exists:medical_insurances,id'],
            'practice_id' => ['nullable', 'exists:practices,id'],
            'first_time' => ['nullable', 'boolean'],
            'comment' => ['nullable', 'string'],
            'over_appointment' => ['nullable', 'boolean'],
            'dni' => [Rule::excludeIf(fn () => $this->filled('patient_id')), 'required', 'integer'],
            'first_name' => [Rule::excludeIf(fn () => $this->filled('patient_id')), 'required', 'string', 'max:255'],
            'last_name' => [Rule::excludeIf(fn () => $this->filled('patient_id')), 'required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'cell_phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'origin' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function attributes(): array
    {
        return [
            'doctor_id' => 'médico',
            'patient_id' => 'paciente',
            'appointment_date' => 'fecha',
            'appointment_start_time' => 'hora de inicio',
            'appointment_end_time' => 'hora de fin',
            'dni' => 'DNI',
            'first_name' => 'nombre',
            'last_name' => 'apellido',
            'medical_insurance_id' => 'obra social',
        ];
    }
}
