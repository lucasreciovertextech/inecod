<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Actions\CreateAppointmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicBookingRequest;
use App\Http\Requests\VerifyBookingPatientRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\User;
use App\Services\AppointmentAvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class BookingController extends Controller
{
    private const SESSION_PATIENT_KEY = 'booking.patient_id';

    public function __construct(
        private AppointmentAvailabilityService $availability,
        private CreateAppointmentAction $createAppointment
    ) {}

    public function index(): View
    {
        session()->forget(self::SESSION_PATIENT_KEY);

        return view('public.booking.identify');
    }

    public function verify(VerifyBookingPatientRequest $request): RedirectResponse|View
    {
        $patient = Patient::query()
            ->active()
            ->where('dni', $request->integer('dni'))
            ->first();

        if (! $patient) {
            return back()
                ->withInput()
                ->withErrors([
                    'dni' => 'No encontramos su DNI en nuestros registros. Comuníquese con el consultorio para registrarse como paciente antes de reservar un turno.',
                ]);
        }

        session([self::SESSION_PATIENT_KEY => $patient->id]);

        return redirect()->route('public.booking.select');
    }

    public function select(Request $request): View|RedirectResponse
    {
        $patient = $this->bookingPatient();
        if ($patient instanceof RedirectResponse) {
            return $patient;
        }

        $specialties = Specialty::query()
            ->whereHas('doctorData.doctor', fn ($q) => $q->active()->doctors())
            ->alphabetical()
            ->get();

        $doctorsQuery = User::query()
            ->active()
            ->doctors()
            ->with(['doctorData.specialty'])
            ->doctorsAlphabetical();

        if ($request->filled('q')) {
            $term = $request->string('q');
            $doctorsQuery->where(function ($query) use ($term) {
                $query->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhereHas('doctorData', fn ($q) => $q
                        ->where('first_name', 'like', "%{$term}%")
                        ->orWhere('last_name', 'like', "%{$term}%"));
            });
        }

        return view('public.booking.select', [
            'patient' => $patient,
            'specialties' => $specialties,
            'doctors' => $doctorsQuery->get(),
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function doctors(Specialty $specialty): View|RedirectResponse
    {
        $patient = $this->bookingPatient();
        if ($patient instanceof RedirectResponse) {
            return $patient;
        }

        $doctors = User::query()
            ->active()
            ->doctors()
            ->whereHas('doctorData', fn ($q) => $q->where('specialty_id', $specialty->id))
            ->with('doctorData.specialty')
            ->doctorsAlphabetical()
            ->get();

        return view('public.booking.doctors', compact('patient', 'specialty', 'doctors'));
    }

    public function schedule(User $doctor): View|RedirectResponse
    {
        $patient = $this->bookingPatient();
        if ($patient instanceof RedirectResponse) {
            return $patient;
        }

        abort_unless($doctor->isDoctor() && $doctor->active, 404);
        $doctor->load('doctorData.specialty');

        return view('public.booking.schedule', compact('patient', 'doctor'));
    }

    public function days(User $doctor): JsonResponse|RedirectResponse
    {
        $redirect = $this->bookingPatient();
        if ($redirect instanceof RedirectResponse) {
            return $redirect;
        }

        abort_unless($doctor->isDoctor() && $doctor->active, 404);

        return response()->json([
            'days' => $this->availability->availableDays($doctor)->values(),
        ]);
    }

    public function slots(Request $request, User $doctor): JsonResponse|RedirectResponse
    {
        $redirect = $this->bookingPatient();
        if ($redirect instanceof RedirectResponse) {
            return $redirect;
        }

        abort_unless($doctor->isDoctor() && $doctor->active, 404);

        $request->validate(['date' => ['required', 'date', 'after_or_equal:today']]);

        $slots = $this->availability->availableSlots($doctor, Carbon::parse($request->date('date')));

        return response()->json(['slots' => $slots]);
    }

    public function store(StorePublicBookingRequest $request): RedirectResponse
    {
        $patient = $this->bookingPatient();
        if ($patient instanceof RedirectResponse) {
            return $patient;
        }

        if ((int) $request->integer('patient_id') !== $patient->id) {
            return redirect()
                ->route('public.booking.index')
                ->with('error', 'Tu sesión expiró. Volvé a ingresar tu DNI.');
        }

        $appointment = $this->createAppointment->handle($request->validated());

        session()->forget(self::SESSION_PATIENT_KEY);

        return redirect()->route('public.booking.confirmation', $appointment)
            ->with('success', 'Turno reservado correctamente.');
    }

    public function confirmation(Appointment $appointment): View
    {
        abort_if($appointment->origin !== 'web' || $appointment->is_legacy, 404);
        $appointment->load(['doctor.doctorData', 'patient']);

        return view('public.booking.confirmation', compact('appointment'));
    }

    private function bookingPatient(): Patient|RedirectResponse
    {
        $patientId = session(self::SESSION_PATIENT_KEY);

        if (! $patientId) {
            return redirect()
                ->route('public.booking.index')
                ->with('error', 'Ingresá tu DNI para comenzar la reserva de turno.');
        }

        $patient = Patient::query()->active()->find($patientId);

        if (! $patient) {
            session()->forget(self::SESSION_PATIENT_KEY);

            return redirect()
                ->route('public.booking.index')
                ->with('error', 'Tu sesión expiró. Volvé a ingresar tu DNI.');
        }

        return $patient;
    }
}
