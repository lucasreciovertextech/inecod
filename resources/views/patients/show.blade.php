@extends('layouts.admin')

@section('title', $patient->fullName())

@section('content')
<x-admin.page-header
    :title="$patient->fullName()"
    :description="'DNI '.$patient->dni.' · '.($patient->medicalInsurance?->name ?? 'Sin obra social')"
>
    <x-slot:actions>
        <a href="{{ route('patients.expediente', $patient) }}" class="btn-admin">
            <i class="fa-solid fa-folder-open"></i>
            Ver expediente
        </a>
        @can('update', $patient)
            <a href="{{ route('patients.edit', $patient) }}" class="btn-admin-ghost">
                <i class="fa-solid fa-pen-to-square"></i>
                Editar
            </a>
        @endcan
    </x-slot:actions>
</x-admin.page-header>

@include('patients.partials.ficha-summary')

<x-admin.card title="Turnos actuales" class="mb-6" :padding="false">
    <div class="admin-table-wrap">
        <table class="admin-table min-w-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Médico</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patient->appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date?->format('d/m/Y') }}</td>
                        <td>{{ $appointment->appointment_start_time }}</td>
                        <td>{{ $appointment->doctor?->fullName() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-inecod-black/50">Sin turnos actuales.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>

<div class="grid gap-6 lg:grid-cols-3">
    <x-admin.card title="Historias clínicas">
        <div class="mb-4">
            <a href="{{ route('patients.expediente', ['patient' => $patient, 'tab' => 'historia']) }}" class="btn-admin-ghost text-sm">
                <i class="fa-solid fa-folder-open"></i>
                Ver en expediente
            </a>
        </div>
        @forelse($patient->medicalRecords->take(5) as $record)
            <p class="mb-2">
                <a href="{{ route('medical-records.show', $record) }}" class="admin-table__link">
                    Historia #{{ $record->id }}
                </a>
                <span class="text-xs text-inecod-black/50">
                    · {{ $record->updated_at?->format('d/m/Y') }}
                </span>
            </p>
        @empty
            <p class="text-sm text-inecod-black/50">Sin historias clínicas.</p>
        @endforelse
    </x-admin.card>

    <x-admin.card title="Estudios">
        <div class="mb-4">
            <a href="{{ route('patients.expediente', ['patient' => $patient, 'tab' => 'estudios']) }}" class="btn-admin-ghost text-sm">
                <i class="fa-solid fa-folder-open"></i>
                Ver en expediente
            </a>
        </div>
        @forelse($patient->studies as $study)
            <p class="mb-2">
                <a href="{{ route('studies.show', $study) }}" class="admin-table__link">
                    {{ $study->practice?->name ?? 'Estudio' }}
                </a>
            </p>
        @empty
            <p class="text-sm text-inecod-black/50">Sin estudios.</p>
        @endforelse
    </x-admin.card>

    <x-admin.card title="Cirugías">
        <div class="mb-4">
            <a href="{{ route('patients.expediente', ['patient' => $patient, 'tab' => 'cirugias']) }}" class="btn-admin-ghost text-sm">
                <i class="fa-solid fa-folder-open"></i>
                Ver en expediente
            </a>
        </div>
        @forelse($patient->surgeries as $surgery)
            <p class="mb-2">
                <a href="{{ route('surgeries.show', $surgery) }}" class="admin-table__link">
                    Cirugía {{ $surgery->surgery_date?->format('d/m/Y') ?? '' }}
                </a>
            </p>
        @empty
            <p class="text-sm text-inecod-black/50">Sin cirugías.</p>
        @endforelse
    </x-admin.card>
</div>
@endsection
