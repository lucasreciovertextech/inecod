<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SurgeryRequest;
use App\Models\Patient;
use App\Models\Surgery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class SurgeryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Surgery::class);

        $surgeries = Surgery::query()
            ->with('patient')
            ->orderByPatientName()
            ->paginate(20);

        return view('surgeries.index', compact('surgeries'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Surgery::class);

        return view('surgeries.create', [
            'patients' => Patient::query()->active()->alphabetical()->get(),
            'selectedPatient' => $request->integer('patient_id') ?: null,
        ]);
    }

    public function store(SurgeryRequest $request): RedirectResponse
    {
        $surgery = Surgery::query()->create($request->validated());
        $surgery->load('patient');

        if ($surgery->patient) {
            return redirect()->route('patients.expediente', ['patient' => $surgery->patient, 'tab' => 'cirugias'])
                ->with('success', 'Cirugía registrada.');
        }

        return redirect()->route('surgeries.show', $surgery)->with('success', 'Cirugía registrada.');
    }

    public function show(Surgery $surgery): View
    {
        $this->authorize('view', $surgery);
        $surgery->load('patient');

        return view('surgeries.show', compact('surgery'));
    }

    public function edit(Surgery $surgery): View
    {
        $this->authorize('update', $surgery);

        return view('surgeries.edit', [
            'surgery' => $surgery,
            'patients' => Patient::query()->active()->alphabetical()->get(),
        ]);
    }

    public function update(SurgeryRequest $request, Surgery $surgery): RedirectResponse
    {
        $surgery->update($request->validated());
        $surgery->load('patient');

        if ($surgery->patient) {
            return redirect()->route('patients.expediente', ['patient' => $surgery->patient, 'tab' => 'cirugias'])
                ->with('success', 'Cirugía actualizada.');
        }

        return redirect()->route('surgeries.show', $surgery)->with('success', 'Cirugía actualizada.');
    }
}
