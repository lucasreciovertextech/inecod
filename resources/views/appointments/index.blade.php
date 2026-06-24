@extends('layouts.admin')

@section('title', 'Turnos')

@section('content')
<x-admin.page-header
    title="Turnos"
    :description="$isDailyAgenda
        ? 'Agenda del ' . $selectedDate->format('d/m/Y') . ' — ' . $selectedDoctor->fullName()
        : 'Consultá la agenda por médico y fecha'"
>
    <x-slot:actions>
        @if($isDailyAgenda)
            <button type="button" class="btn-admin-ghost" onclick="window.print()">
                <i class="fa-solid fa-print"></i>
                Imprimir
            </button>
        @endif
        <a href="{{ route('appointments.create', array_filter(['doctor_id' => request('doctor_id')])) }}" class="btn-admin">
            <i class="fa-solid fa-plus"></i>
            Nuevo turno
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card class="mb-6 no-print">
    <form method="GET" class="filter-grid">
        <div class="md:col-span-5">
            <label for="doctor_id" class="form-label">Médico</label>
            <select class="form-input" id="doctor_id" name="doctor_id" required>
                <option value="">Seleccionar médico</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                        {{ $doctor->listName() }}
                        @if($doctor->doctorData?->specialty?->name)
                            — {{ $doctor->doctorData->specialty->name }}
                        @endif
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-4">
            <label for="date" class="form-label">Fecha</label>
            <input
                class="form-input"
                type="date"
                id="date"
                name="date"
                value="{{ request('date', now()->format('Y-m-d')) }}"
                required
            >
        </div>
        <div class="md:col-span-3 flex flex-col gap-2 sm:flex-row">
            <button type="submit" class="btn-admin w-full">
                <i class="fa-solid fa-calendar-day"></i>
                Ver agenda
            </button>
            <a href="{{ route('appointments.index') }}" class="btn-admin-ghost w-full text-center">
                Limpiar
            </a>
        </div>
    </form>
</x-admin.card>

@if($isDailyAgenda)
    <x-admin.card class="mb-6 agenda-summary">
        <div class="detail-grid">
            <div class="detail-field">
                <p class="detail-field__label">Médico</p>
                <p class="detail-field__value">{{ $selectedDoctor->fullName() }}</p>
            </div>
            <div class="detail-field">
                <p class="detail-field__label">Fecha</p>
                <p class="detail-field__value">{{ $selectedDate->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY') }}</p>
            </div>
            <div class="detail-field">
                <p class="detail-field__label">Turnos del día</p>
                <p class="detail-field__value">{{ $appointments->count() }}</p>
            </div>
            <div class="detail-field">
                <p class="detail-field__label">Especialidad</p>
                <p class="detail-field__value">{{ $selectedDoctor->doctorData?->specialty?->name ?? '—' }}</p>
            </div>
        </div>
    </x-admin.card>
@endif

<x-admin.card :padding="false" :title="$isDailyAgenda ? 'Agenda del día' : 'Listado de turnos'">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    @unless($isDailyAgenda)
                        <th>Fecha</th>
                    @endunless
                    <th>Hora</th>
                    @unless($isDailyAgenda)
                        <th>Médico</th>
                    @endunless
                    <th>Paciente</th>
                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Obra social</th>
                    <th>Estado</th>
                    <th>Origen</th>
                    <th class="col-actions no-print">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appointment)
                    <tr @class(['opacity-60' => $appointment->isCancelled()])>
                        @unless($isDailyAgenda)
                            <td>{{ $appointment->appointment_date?->format('d/m/Y') }}</td>
                        @endunless
                        <td>{{ substr((string) $appointment->appointment_start_time, 0, 5) }} - {{ substr((string) $appointment->appointment_end_time, 0, 5) }}</td>
                        @unless($isDailyAgenda)
                            <td>{{ $appointment->doctor?->fullName() }}</td>
                        @endunless
                        <td>{{ $appointment->patient?->fullName() ?? trim(($appointment->patient_name ?? '').' '.($appointment->patient_last_name ?? '')) ?: '—' }}</td>
                        <td>{{ $appointment->patient?->dni ?? $appointment->patient_dni ?? '—' }}</td>
                        <td>{{ $appointment->patient?->phone ?? $appointment->patient?->cell_phone ?? $appointment->patient_telephone ?? '—' }}</td>
                        <td>{{ $appointment->medicalInsurance?->name ?? $appointment->patient?->medicalInsurance?->name ?? '—' }}</td>
                        <td>
                            <span class="status-badge status-badge--{{ $appointment->isCancelled() ? 'cancelled' : ($appointment->done ? 'done' : 'pending') }}">
                                {{ $appointment->statusLabel() }}
                            </span>
                        </td>
                        <td>{{ $appointment->origin ?? 'admin' }}</td>
                        <td class="col-actions no-print">
                            @include('appointments.partials.row-actions', ['appointment' => $appointment])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isDailyAgenda ? 8 : 10 }}" class="py-8 text-center text-slate-500">
                            @if($isDailyAgenda)
                                No hay turnos registrados para este médico en la fecha seleccionada.
                            @else
                                Seleccioná un médico y una fecha para ver la agenda del día.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(! $isDailyAgenda && $appointments instanceof \Illuminate\Pagination\LengthAwarePaginator && $appointments->hasPages())
        <div class="border-t border-slate-200 px-4 py-3 sm:px-6 no-print">
            {{ $appointments->links() }}
        </div>
    @endif
</x-admin.card>
@endsection

@push('styles')
<style>
    @media print {
        .no-print,
        .admin-sidebar,
        .admin-navbar,
        .admin-footer,
        .admin-page-header .flex.shrink-0 {
            display: none !important;
        }

        .admin-main {
            padding: 0 !important;
        }

        .admin-shell > div {
            margin-left: 0 !important;
        }

        .agenda-summary {
            break-inside: avoid;
        }
    }
</style>
@endpush
