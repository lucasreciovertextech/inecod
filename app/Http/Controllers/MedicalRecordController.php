<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\MedicalRecordRequest;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class MedicalRecordController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MedicalRecord::class);

        $records = MedicalRecord::query()
            ->with('patient')
            ->orderByPatientName()
            ->paginate(20);

        return view('medical-records.index', compact('records'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', MedicalRecord::class);

        return view('medical-records.create', [
            'patients' => Patient::query()->active()->alphabetical()->get(),
            'selectedPatient' => $request->integer('patient_id') ?: null,
        ]);
    }

    public function store(MedicalRecordRequest $request): RedirectResponse
    {
        $record = MedicalRecord::query()->create($request->validated());
        $record->load('patient');

        if ($record->patient) {
            return redirect()->route('patients.expediente', ['patient' => $record->patient, 'tab' => 'historia'])
                ->with('success', 'Historia clínica guardada.');
        }

        return redirect()->route('medical-records.show', $record)
            ->with('success', 'Historia clínica guardada.');
    }

    public function show(MedicalRecord $medicalRecord): View
    {
        $this->authorize('view', $medicalRecord);
        $medicalRecord->load(['patient.documentType', 'patient.maritalStatus', 'patient.medicalInsurance']);

        return view('medical-records.show', ['record' => $medicalRecord]);
    }

    public function edit(MedicalRecord $medicalRecord): View
    {
        $this->authorize('update', $medicalRecord);

        return view('medical-records.edit', [
            'record' => $medicalRecord,
            'patients' => Patient::query()->active()->alphabetical()->get(),
        ]);
    }

    public function update(MedicalRecordRequest $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        $medicalRecord->update($request->validated());
        $medicalRecord->load('patient');

        if ($medicalRecord->patient) {
            return redirect()->route('patients.expediente', ['patient' => $medicalRecord->patient, 'tab' => 'historia'])
                ->with('success', 'Historia clínica actualizada.');
        }

        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Historia clínica actualizada.');
    }
}
