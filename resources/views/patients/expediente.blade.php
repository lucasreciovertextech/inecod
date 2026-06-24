@extends('layouts.admin')

@section('title', 'Expediente — '.$patient->fullName())

@section('content')
@php
    $activeTab = request('tab', 'historia');
    if (! in_array($activeTab, ['historia', 'estudios', 'cirugias'], true)) {
        $activeTab = 'historia';
    }
@endphp

<x-admin.page-header
    title="Expediente"
    :description="$patient->fullName().' · DNI '.$patient->dni"
>
    <x-slot:actions>
        <a href="{{ route('patients.show', $patient) }}" class="btn-admin-ghost">
            <i class="fa-solid fa-user"></i>
            Ficha del paciente
        </a>
        @can('update', $patient)
            <a href="{{ route('patients.edit', $patient) }}" class="btn-admin-ghost">
                <i class="fa-solid fa-pen-to-square"></i>
                Editar paciente
            </a>
        @endcan
    </x-slot:actions>
</x-admin.page-header>

@include('patients.partials.ficha-summary')

<div class="mb-6 flex flex-wrap gap-2 border-b border-slate-200" role="tablist">
    <a
        href="{{ route('patients.expediente', ['patient' => $patient, 'tab' => 'historia']) }}"
        class="expediente-tab {{ $activeTab === 'historia' ? 'expediente-tab--active' : '' }}"
        role="tab"
    >
        <i class="fa-solid fa-file-medical"></i>
        Historia clínica
        <span class="expediente-tab__count">{{ $records->total() }}</span>
    </a>
    <a
        href="{{ route('patients.expediente', ['patient' => $patient, 'tab' => 'estudios']) }}"
        class="expediente-tab {{ $activeTab === 'estudios' ? 'expediente-tab--active' : '' }}"
        role="tab"
    >
        <i class="fa-solid fa-microscope"></i>
        Estudios
        <span class="expediente-tab__count">{{ $studies->total() }}</span>
    </a>
    <a
        href="{{ route('patients.expediente', ['patient' => $patient, 'tab' => 'cirugias']) }}"
        class="expediente-tab {{ $activeTab === 'cirugias' ? 'expediente-tab--active' : '' }}"
        role="tab"
    >
        <i class="fa-solid fa-kit-medical"></i>
        Cirugías
        <span class="expediente-tab__count">{{ $surgeries->total() }}</span>
    </a>
</div>

@if ($activeTab === 'historia')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-sm font-bold text-inecod-black">
            {{ $records->total() === 1 ? '1 historia registrada' : $records->total().' historias registradas' }}
        </h2>
        @can('create', App\Models\MedicalRecord::class)
            <a href="{{ route('medical-records.create', ['patient_id' => $patient->id]) }}" class="btn-admin">
                <i class="fa-solid fa-plus"></i>
                Nueva historia
            </a>
        @endcan
    </div>

    @forelse($records as $record)
        @include('patients.partials.medical-record-card', ['record' => $record])
    @empty
        <x-admin.card>
            <div class="py-8 text-center">
                <i class="fa-solid fa-file-medical mb-3 text-3xl text-inecod-black/20"></i>
                <p class="text-sm text-inecod-black/50">Este paciente no tiene historias clínicas registradas.</p>
                @can('create', App\Models\MedicalRecord::class)
                    <a href="{{ route('medical-records.create', ['patient_id' => $patient->id]) }}" class="btn-admin mt-4">
                        <i class="fa-solid fa-plus"></i>
                        Crear primera historia
                    </a>
                @endcan
            </div>
        </x-admin.card>
    @endforelse

    @if ($records->hasPages())
        <div class="mt-2">
            {{ $records->appends(['tab' => 'historia'])->links() }}
        </div>
    @endif
@endif

@if ($activeTab === 'estudios')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-sm font-bold text-inecod-black">
            {{ $studies->total() === 1 ? '1 estudio registrado' : $studies->total().' estudios registrados' }}
        </h2>
        @can('create', App\Models\Study::class)
            <a href="{{ route('studies.create', ['patient_id' => $patient->id]) }}" class="btn-admin">
                <i class="fa-solid fa-plus"></i>
                Nuevo estudio
            </a>
        @endcan
    </div>

    @if($studies->count())
        <x-admin.card :padding="false">
            <div class="admin-table-wrap">
                <table class="admin-table min-w-0">
                    <thead>
                        <tr>
                            <th>Práctica</th>
                            <th>Fecha</th>
                            <th class="col-actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studies as $study)
                            <tr>
                                <td>{{ $study->practice?->name ?? '—' }}</td>
                                <td>{{ $study->date?->format('d/m/Y') ?? '—' }}</td>
                                <td class="col-actions">
                                    <x-admin.row-actions>
                                        <x-admin.row-action
                                            :href="route('studies.show', $study)"
                                            variant="expediente"
                                            icon="fa-eye"
                                            title="Ver estudio"
                                        />
                                        @can('update', $study)
                                            <x-admin.row-action
                                                :href="route('studies.edit', $study)"
                                                variant="edit"
                                                icon="fa-pen-to-square"
                                                title="Editar estudio"
                                            />
                                        @endcan
                                    </x-admin.row-actions>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-admin.card>

        @if ($studies->hasPages())
            <div class="mt-2">
                {{ $studies->appends(['tab' => 'estudios'])->links() }}
            </div>
        @endif
    @else
        <x-admin.card>
            <div class="py-8 text-center">
                <i class="fa-solid fa-microscope mb-3 text-3xl text-inecod-black/20"></i>
                <p class="text-sm text-inecod-black/50">Este paciente no tiene estudios registrados.</p>
                @can('create', App\Models\Study::class)
                    <a href="{{ route('studies.create', ['patient_id' => $patient->id]) }}" class="btn-admin mt-4">
                        <i class="fa-solid fa-plus"></i>
                        Cargar primer estudio
                    </a>
                @endcan
            </div>
        </x-admin.card>
    @endif
@endif

@if ($activeTab === 'cirugias')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-sm font-bold text-inecod-black">
            {{ $surgeries->total() === 1 ? '1 cirugía registrada' : $surgeries->total().' cirugías registradas' }}
        </h2>
        @can('create', App\Models\Surgery::class)
            <a href="{{ route('surgeries.create', ['patient_id' => $patient->id]) }}" class="btn-admin">
                <i class="fa-solid fa-plus"></i>
                Nueva cirugía
            </a>
        @endcan
    </div>

    @if($surgeries->count())
        <x-admin.card :padding="false">
            <div class="admin-table-wrap">
                <table class="admin-table min-w-0">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Diagnóstico preoperatorio</th>
                            <th class="col-actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($surgeries as $surgery)
                            <tr>
                                <td>{{ $surgery->surgery_date?->format('d/m/Y') ?? '—' }}</td>
                                <td>{{ Str::limit($surgery->preop_diagnosis ?? '—', 80) }}</td>
                                <td class="col-actions">
                                    <x-admin.row-actions>
                                        <x-admin.row-action
                                            :href="route('surgeries.show', $surgery)"
                                            variant="expediente"
                                            icon="fa-eye"
                                            title="Ver cirugía"
                                        />
                                        @can('update', $surgery)
                                            <x-admin.row-action
                                                :href="route('surgeries.edit', $surgery)"
                                                variant="edit"
                                                icon="fa-pen-to-square"
                                                title="Editar cirugía"
                                            />
                                        @endcan
                                    </x-admin.row-actions>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-admin.card>

        @if ($surgeries->hasPages())
            <div class="mt-2">
                {{ $surgeries->appends(['tab' => 'cirugias'])->links() }}
            </div>
        @endif
    @else
        <x-admin.card>
            <div class="py-8 text-center">
                <i class="fa-solid fa-kit-medical mb-3 text-3xl text-inecod-black/20"></i>
                <p class="text-sm text-inecod-black/50">Este paciente no tiene cirugías registradas.</p>
                @can('create', App\Models\Surgery::class)
                    <a href="{{ route('surgeries.create', ['patient_id' => $patient->id]) }}" class="btn-admin mt-4">
                        <i class="fa-solid fa-plus"></i>
                        Cargar primera cirugía
                    </a>
                @endcan
            </div>
        </x-admin.card>
    @endif
@endif
@endsection
