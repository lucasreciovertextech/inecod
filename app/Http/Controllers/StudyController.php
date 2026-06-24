<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StudyRequest;
use App\Models\Attachment;
use App\Models\Patient;
use App\Models\Practice;
use App\Models\Study;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

final class StudyController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Study::class);

        $studies = Study::query()
            ->with(['patient', 'practice'])
            ->orderByPatientName()
            ->paginate(20);

        return view('studies.index', compact('studies'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Study::class);

        return view('studies.create', [
            'patients' => Patient::query()->active()->alphabetical()->get(),
            'practices' => Practice::query()->active()->alphabetical()->get(),
            'selectedPatient' => $request->integer('patient_id') ?: null,
        ]);
    }

    public function store(StudyRequest $request): RedirectResponse
    {
        $study = Study::query()->create($request->safe()->except('attachment'));
        $study->load('patient');

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('studies', 'local');

            Attachment::query()->create([
                'attachable_type' => 'Study',
                'attachable_id' => $study->id,
                'data_file_name' => basename($path),
                'data_content_type' => $file->getMimeType(),
                'data_file_size' => $file->getSize(),
                'data_updated_at' => now(),
            ]);
        }

        if ($study->patient) {
            return redirect()->route('patients.expediente', ['patient' => $study->patient, 'tab' => 'estudios'])
                ->with('success', 'Estudio registrado.');
        }

        return redirect()->route('studies.show', $study)->with('success', 'Estudio registrado.');
    }

    public function show(Study $study): View
    {
        $this->authorize('view', $study);
        $study->load(['patient', 'practice', 'attachments']);

        return view('studies.show', compact('study'));
    }

    public function edit(Study $study): View
    {
        $this->authorize('update', $study);

        return view('studies.edit', [
            'study' => $study,
            'patients' => Patient::query()->active()->alphabetical()->get(),
            'practices' => Practice::query()->active()->alphabetical()->get(),
        ]);
    }

    public function update(StudyRequest $request, Study $study): RedirectResponse
    {
        $study->update($request->safe()->except('attachment'));

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('studies', 'local');

            Attachment::query()->create([
                'attachable_type' => 'Study',
                'attachable_id' => $study->id,
                'data_file_name' => basename($path),
                'data_content_type' => $file->getMimeType(),
                'data_file_size' => $file->getSize(),
                'data_updated_at' => now(),
            ]);
        }

        $study->load('patient');

        if ($study->patient) {
            return redirect()->route('patients.expediente', ['patient' => $study->patient, 'tab' => 'estudios'])
                ->with('success', 'Estudio actualizado.');
        }

        return redirect()->route('studies.show', $study)->with('success', 'Estudio actualizado.');
    }
}
