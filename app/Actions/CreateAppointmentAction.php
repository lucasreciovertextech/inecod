<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\AppointmentKind;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Services\AppointmentAvailabilityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CreateAppointmentAction
{
    public function __construct(
        private AppointmentAvailabilityService $availability
    ) {}

    public function handle(array $data): Appointment
    {
        return DB::transaction(function () use ($data): Appointment {
            $doctor = User::query()->active()->doctors()->findOrFail($data['doctor_id']);
            $date = Carbon::parse($data['appointment_date']);
            $start = $data['appointment_start_time'];
            $end = $data['appointment_end_time'];
            $isOverAppointment = ! empty($data['over_appointment']);

            if ($isOverAppointment) {
                $this->availability->assertSobreturnoTime($doctor, $date, $start, $end);
            } elseif (! $this->availability->isSlotAvailable($doctor, $date, $start, $end)) {
                throw ValidationException::withMessages([
                    'appointment_start_time' => 'El horario seleccionado ya no está disponible.',
                ]);
            }

            $patient = $this->resolvePatient($data);

            return Appointment::query()->create([
                'is_legacy' => false,
                'appointment_date' => $date->toDateString(),
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'particular' => $data['particular'] ?? false,
                'medical_insurance_id' => $data['medical_insurance_id'] ?? $patient->medical_insurance_id,
                'appointment_kind' => $data['appointment_kind'] ?? AppointmentKind::Consulta->value,
                'practice_id' => $data['practice_id'] ?? null,
                'patient_dni' => $patient->dni,
                'patient_name' => $patient->first_name,
                'patient_last_name' => $patient->last_name,
                'patient_telephone' => $patient->phone ?? $patient->cell_phone,
                'appointment_start_time' => $start,
                'appointment_end_time' => $end,
                'without_time' => false,
                'over_appointment_date' => $isOverAppointment ? $start : null,
                'first_time' => $data['first_time'] ?? false,
                'comment' => $data['comment'] ?? null,
                'origin' => $data['origin'] ?? 'admin',
            ]);
        });
    }

    private function resolvePatient(array $data): Patient
    {
        if (! empty($data['patient_id'])) {
            $patient = Patient::query()->active()->find($data['patient_id']);

            if ($patient) {
                return $patient;
            }
        }

        if (($data['origin'] ?? null) === 'web') {
            throw ValidationException::withMessages([
                'patient_id' => 'No se encontró un paciente registrado para reservar el turno.',
            ]);
        }

        $patient = Patient::query()->where('dni', $data['dni'])->first();

        if ($patient) {
            $patient->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'] ?? $patient->phone,
                'cell_phone' => $data['cell_phone'] ?? $patient->cell_phone,
                'email' => $data['email'] ?? $patient->email,
                'medical_insurance_id' => $data['medical_insurance_id'] ?? $patient->medical_insurance_id,
            ]);

            return $patient->fresh();
        }

        return Patient::query()->create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'dni' => $data['dni'],
            'phone' => $data['phone'] ?? null,
            'cell_phone' => $data['cell_phone'] ?? null,
            'email' => $data['email'] ?? null,
            'medical_insurance_id' => $data['medical_insurance_id'] ?? null,
            'document_type_id' => $data['document_type_id'] ?? 1,
            'active' => true,
        ]);
    }
}
