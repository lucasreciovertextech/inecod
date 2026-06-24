@extends('layouts.admin')

@section('title', $doctor->fullName())

@section('content')
<x-admin.page-header
    :title="$doctor->fullName()"
    :description="$doctor->doctorData?->specialty?->name ?? 'Sin especialidad'"
>
    <x-slot:actions>
        @can('update', $doctor)
            <a href="{{ route('doctors.edit', $doctor) }}" class="btn-admin">
                <i class="fa-solid fa-pen-to-square"></i>
                Editar
            </a>
        @endcan
        <a href="{{ route('doctors.index') }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card title="Ficha del médico" class="mb-6">
    <div class="detail-grid">
        <div class="detail-field">
            <p class="detail-field__label">Nombre completo</p>
            <p class="detail-field__value">{{ $doctor->fullName() }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Email</p>
            <p class="detail-field__value">{{ $doctor->email ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Especialidad</p>
            <p class="detail-field__value">{{ $doctor->doctorData?->specialty?->name ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Categoría</p>
            <p class="detail-field__value">{{ $doctor->doctorData?->category?->name ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Duración turno</p>
            <p class="detail-field__value">{{ $doctor->doctorData?->shift_time ? $doctor->doctorData->shift_time.' min' : '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Precio consulta</p>
            <p class="detail-field__value">
                @if($doctor->doctorData?->consult_price)
                    ${{ number_format((float) $doctor->doctorData->consult_price, 2, ',', '.') }}
                @else
                    —
                @endif
            </p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Teléfono</p>
            <p class="detail-field__value">{{ $doctor->doctorData?->phone ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Celular</p>
            <p class="detail-field__value">{{ $doctor->doctorData?->cell_phone ?? '—' }}</p>
        </div>
    </div>
</x-admin.card>

<x-admin.card title="Horarios semanales" :padding="false">
    <div class="admin-table-wrap">
        <table class="admin-table min-w-0">
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Desde</th>
                    <th>Hasta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctor->workingDays as $day)
                    <tr>
                        <td>{{ $day->day_of_week->label() }}</td>
                        <td>{{ substr((string) $day->start_time, 0, 5) }}</td>
                        <td>{{ substr((string) $day->end_time, 0, 5) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-slate-500">Sin horarios cargados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
