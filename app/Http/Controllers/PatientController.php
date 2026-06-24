<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\DocumentType;
use App\Models\MaritalStatus;
use App\Models\MedicalInsurance;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Patient::class);

        $patients = Patient::query()
            ->with(['medicalInsurance'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->string('q');
                $q->where(function ($query) use ($term) {
                    $query->where('first_name', 'like', "%{$term}%")
                        ->orWhere('last_name', 'like', "%{$term}%")
                        ->orWhere('dni', 'like', "%{$term}%");
                });
            })
            ->alphabetical()
            ->paginate(20)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create(): View
    {
        $this->authorize('create', Patient::class);

        return view('patients.create', $this->formData());
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        $patient = Patient::query()->create([
            ...$request->validated(),
            'active' => true,
        ]);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Paciente creado correctamente.');
    }

    public function show(Patient $patient): View
    {
        $this->authorize('view', $patient);
        $patient->load(['medicalInsurance', 'documentType', 'maritalStatus', 'appointments' => fn ($q) => $q->current()->latest('appointment_date'), 'medicalRecords', 'studies.practice', 'surgeries']);

        return view('patients.show', compact('patient'));
    }

    public function expediente(Patient $patient): View
    {
        $this->authorize('view', $patient);
        $patient->load(['documentType', 'maritalStatus', 'medicalInsurance']);

        $records = $patient->medicalRecords()
            ->latest('updated_at')
            ->paginate(10, ['*'], 'historia_page');

        $studies = $patient->studies()
            ->with('practice')
            ->latest('date')
            ->paginate(10, ['*'], 'estudios_page');

        $surgeries = $patient->surgeries()
            ->latest('surgery_date')
            ->paginate(10, ['*'], 'cirugias_page');

        return view('patients.expediente', compact('patient', 'records', 'studies', 'surgeries'));
    }

    public function edit(Patient $patient): View
    {
        $this->authorize('update', $patient);

        return view('patients.edit', array_merge(['patient' => $patient], $this->formData()));
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $patient->update($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $this->authorize('delete', $patient);
        $patient->update(['active' => false, 'deactivated_at' => now()]);

        return redirect()->route('patients.index')
            ->with('success', 'Paciente desactivado.');
    }

    private function formData(): array
    {
        return [
            'documentTypes' => DocumentType::query()->alphabetical()->get(),
            'maritalStatuses' => MaritalStatus::query()->active()->alphabetical()->get(),
            'medicalInsurances' => MedicalInsurance::query()->active()->alphabetical()->get(),
        ];
    }
}
