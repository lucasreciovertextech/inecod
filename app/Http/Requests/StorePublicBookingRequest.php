<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublicBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'patient_id' => session('booking.patient_id'),
            'origin' => 'web',
        ]);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_start_time' => ['required', 'date_format:H:i'],
            'appointment_end_time' => ['required', 'date_format:H:i', 'after:appointment_start_time'],
            'comment' => ['nullable', 'string'],
            'origin' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function attributes(): array
    {
        return [
            'patient_id' => 'paciente',
            'doctor_id' => 'médico',
            'appointment_date' => 'fecha',
            'appointment_start_time' => 'hora de inicio',
            'appointment_end_time' => 'hora de fin',
            'comment' => 'comentario',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Tu sesión expiró. Volvé a ingresar tu DNI.',
            'appointment_date.required' => 'Seleccioná un día para el turno.',
            'appointment_start_time.required' => 'Seleccioná un horario disponible.',
            'appointment_end_time.required' => 'Seleccioná un horario disponible.',
        ];
    }
}
