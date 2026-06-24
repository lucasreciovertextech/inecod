<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateAppointmentAction;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\MedicalInsurance;
use App\Models\Patient;
use App\Models\Practice;
use App\Models\User;
use App\Services\AppointmentAvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AppointmentController extends Controller
{
    public function __construct(
        private AppointmentAvailabilityService $availability,
        private CreateAppointmentAction $createAppointment
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Appointment::class);

        $doctorId = $request->integer('doctor_id') ?: null;
        $selectedDate = $request->filled('date') ? $request->date('date') : null;
        $isDailyAgenda = $doctorId && $selectedDate;

        $query = Appointment::query()
            ->current()
            ->with(['doctor.doctorData', 'patient.medicalInsurance', 'medicalInsurance'])
            ->when($doctorId, fn ($q) => $q->where('doctor_id', $doctorId))
            ->when($selectedDate, fn ($q) => $q->whereDate('appointment_date', $selectedDate));

        if ($isDailyAgenda) {
            $appointments = $query
                ->orderBy('appointment_start_time')
                ->get();
        } else {
            $appointments = $query
                ->orderByDesc('appointment_date')
                ->orderBy('appointment_start_time')
                ->paginate(25)
                ->withQueryString();
        }

        $doctors = User::query()->active()->doctors()->with('doctorData.specialty')->doctorsAlphabetical()->get();
        $selectedDoctor = $doctorId ? $doctors->firstWhere('id', $doctorId) : null;

        return view('appointments.index', [
            'appointments' => $appointments,
            'doctors' => $doctors,
            'selectedDoctor' => $selectedDoctor,
            'selectedDate' => $selectedDate,
            'isDailyAgenda' => $isDailyAgenda,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Appointment::class);

        return view('appointments.create', [
            'doctors' => User::query()->active()->doctors()->with('doctorData.specialty')->doctorsAlphabetical()->get(),
            'patients' => Patient::query()->active()->alphabetical()->get(),
            'medicalInsurances' => MedicalInsurance::query()->active()->alphabetical()->get(),
            'practices' => Practice::query()->active()->alphabetical()->get(),
            'selectedDoctor' => $request->integer('doctor_id'),
            'selectedPatient' => $request->integer('patient_id'),
        ]);
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $data = array_merge($request->validated(), ['origin' => 'admin']);
        $appointment = $this->createAppointment->handle($data);

        return redirect()->route('appointments.index')
            ->with('success', "Turno reservado para {$appointment->appointment_date->format('d/m/Y')} a las {$appointment->appointment_start_time}.");
    }

    public function edit(Appointment $appointment): View
    {
        $this->authorize('update', $appointment);
        abort_if($appointment->is_legacy, 404);

        $appointment->load(['doctor.doctorData.specialty', 'patient.medicalInsurance', 'medicalInsurance']);

        return view('appointments.edit', compact('appointment'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        abort_if($appointment->is_legacy, 404);

        if ($request->boolean('cancel')) {
            $appointment->update(['cancelled_at' => now()]);

            return redirect()
                ->route('appointments.index', $this->indexFiltersFrom($appointment))
                ->with('success', 'Turno cancelado correctamente.');
        }

        $appointment->update([
            'done' => $request->boolean('done'),
            'evolution' => $request->input('evolution'),
            'comment' => $request->input('comment'),
        ]);

        $message = $appointment->done
            ? 'Turno marcado como completado.'
            : 'Turno actualizado correctamente.';

        return redirect()
            ->route('appointments.index', $this->indexFiltersFrom($appointment))
            ->with('success', $message);
    }

    private function indexFiltersFrom(Appointment $appointment): array
    {
        return array_filter([
            'doctor_id' => $appointment->doctor_id,
            'date' => $appointment->appointment_date?->format('Y-m-d'),
        ]);
    }

    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
        ]);

        $doctor = User::query()->active()->doctors()->findOrFail($request->integer('doctor_id'));
        $date = Carbon::parse($request->date('date'));
        $slots = $this->availability->availableSlots($doctor, $date);

        return response()->json([
            'slots' => $slots,
            'shift_minutes' => $doctor->doctorData?->shift_time ?? 30,
            'working_hours' => $this->availability->workingHoursFor($doctor, $date),
        ]);
    }

    public function days(Request $request): JsonResponse
    {
        $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
        ]);

        $doctor = User::query()->active()->doctors()->findOrFail($request->integer('doctor_id'));

        return response()->json([
            'days' => $this->availability->schedulableDays($doctor)->values(),
        ]);
    }
}
