<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appointment = $this->route('appointment');

        return $appointment instanceof Appointment
            && ($this->user()?->can('update', $appointment) ?? false);
    }

    public function rules(): array
    {
        return [
            'done' => ['nullable', 'boolean'],
            'evolution' => ['nullable', 'string'],
            'comment' => ['nullable', 'string'],
            'cancel' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'evolution' => 'evolución',
            'comment' => 'comentario',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $appointment = $this->route('appointment');

            if (! $appointment instanceof Appointment || $appointment->isCancelled()) {
                $validator->errors()->add('appointment', 'Este turno ya fue cancelado.');

                return;
            }

            if ($this->boolean('cancel') && $this->boolean('done')) {
                $validator->errors()->add('cancel', 'No podés completar y cancelar el turno al mismo tiempo.');
            }
        });
    }
}
