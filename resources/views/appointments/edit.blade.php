@extends('layouts.admin')

@section('title', 'Editar turno')

@section('content')
<x-admin.page-header title="Editar turno">
    <x-slot:actions>
        <a href="{{ route('appointments.index', array_filter(['doctor_id' => $appointment->doctor_id, 'date' => $appointment->appointment_date?->format('Y-m-d')])) }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card title="Datos del turno" class="mb-6">
    <div class="detail-grid">
        <div class="detail-field">
            <p class="detail-field__label">Estado</p>
            <p class="detail-field__value">
                <span class="status-badge status-badge--{{ $appointment->isCancelled() ? 'cancelled' : ($appointment->done ? 'done' : 'pending') }}">
                    {{ $appointment->statusLabel() }}
                </span>
            </p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Fecha</p>
            <p class="detail-field__value">{{ $appointment->appointment_date?->format('d/m/Y') }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Horario</p>
            <p class="detail-field__value">
                {{ substr((string) $appointment->appointment_start_time, 0, 5) }}
                -
                {{ substr((string) $appointment->appointment_end_time, 0, 5) }}
            </p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Médico</p>
            <p class="detail-field__value">{{ $appointment->doctor?->fullName() }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Paciente</p>
            <p class="detail-field__value">{{ $appointment->patient?->fullName() ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Obra social</p>
            <p class="detail-field__value">{{ $appointment->medicalInsurance?->name ?? $appointment->patient?->medicalInsurance?->name ?? '—' }}</p>
        </div>
    </div>
</x-admin.card>

@if($appointment->isCancelled())
    <x-admin.card>
        <p class="text-sm text-slate-600">
            Este turno fue cancelado el {{ $appointment->cancelled_at?->format('d/m/Y H:i') }}.
            Ya no puede modificarse.
        </p>
    </x-admin.card>
@else
    <x-admin.card>
        <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="admin-crud-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="done" value="1" @checked(old('done', $appointment->done))>
                    Turno completado
                </label>
            </div>

            <div class="form-group mt-4">
                <label for="evolution" class="form-label">Evolución / notas de la consulta</label>
                <textarea class="form-input" id="evolution" name="evolution" rows="4">{{ old('evolution', $appointment->evolution) }}</textarea>
            </div>

            <div class="form-group mt-4">
                <label for="comment" class="form-label">Comentario</label>
                <textarea class="form-input" id="comment" name="comment" rows="3">{{ old('comment', $appointment->comment) }}</textarea>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit" class="btn-admin">
                    <i class="fa-solid fa-check"></i>
                    Guardar
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="mt-8 border-t border-slate-200 pt-6" onsubmit="return confirm('¿Cancelar este turno? El horario quedará disponible nuevamente.');">
            @csrf
            @method('PUT')
            <input type="hidden" name="cancel" value="1">
            <p class="mb-3 text-sm font-semibold text-red-700">Cancelar turno</p>
            <p class="mb-4 text-sm text-slate-600">El turno quedará registrado como cancelado y liberará el horario.</p>
            <button type="submit" class="btn-admin-ghost text-red-700 hover:border-red-400 hover:bg-red-50">
                <i class="fa-solid fa-ban"></i>
                Cancelar turno
            </button>
        </form>
    </x-admin.card>
@endif
@endsection
