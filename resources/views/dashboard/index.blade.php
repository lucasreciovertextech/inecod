@extends('layouts.admin')

@section('title', 'Inicio')

@section('content')
<x-admin.page-header
    title="Panel general"
    description="Resumen del consultorio y accesos rápidos."
/>

<div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-admin.stat-card
        label="Pacientes"
        :value="number_format($stats['patients'], 0, ',', '.')"
        icon="fa-solid fa-user-injured"
        :href="route('patients.index')"
    />
    <x-admin.stat-card
        label="Turnos hoy"
        :value="number_format($stats['appointments_today'], 0, ',', '.')"
        icon="fa-solid fa-calendar-day"
        :href="route('appointments.index')"
    />
    <x-admin.stat-card
        label="Médicos activos"
        :value="number_format($stats['doctors'], 0, ',', '.')"
        icon="fa-solid fa-user-doctor"
        :href="route('doctors.index')"
    />
    <x-admin.stat-card
        label="Estudios"
        :value="number_format($stats['studies'], 0, ',', '.')"
        icon="fa-solid fa-microscope"
        :href="route('studies.index')"
    />
</div>

@if ($upcoming->isNotEmpty())
    <x-admin.card title="Próximos turnos" class="mb-6">
        <div class="admin-table-wrap !px-0 !pb-0 !pt-0">
            <table class="admin-table min-w-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Médico</th>
                        <th>Paciente</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($upcoming as $appointment)
                        <tr>
                            <td>{{ $appointment->appointment_date?->format('d/m/Y') }}</td>
                            <td>{{ $appointment->appointment_start_time }}</td>
                            <td>{{ $appointment->doctor?->fullName() }}</td>
                            <td>{{ $appointment->patient?->fullName() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-admin.card>
@endif

<x-admin.card title="Accesos rápidos" class="mb-0">
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        <a href="{{ route('appointments.index') }}" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-calendar-days"></i></span>
            <span class="quick-access-tile__label">Turnos</span>
        </a>
        <a href="{{ route('patients.index') }}" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-user-injured"></i></span>
            <span class="quick-access-tile__label">Pacientes</span>
        </a>
        <a href="{{ route('doctors.index') }}" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-user-doctor"></i></span>
            <span class="quick-access-tile__label">Médicos</span>
        </a>
        <a href="{{ route('medical-records.index') }}" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-file-medical"></i></span>
            <span class="quick-access-tile__label">Historias</span>
        </a>
        <a href="{{ route('studies.index') }}" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-microscope"></i></span>
            <span class="quick-access-tile__label">Estudios</span>
        </a>
        <a href="{{ route('surgeries.index') }}" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-kit-medical"></i></span>
            <span class="quick-access-tile__label">Cirugías</span>
        </a>
        <a href="{{ route('public.booking.index') }}" target="_blank" class="quick-access-tile">
            <span class="quick-access-tile__icon"><i class="fa-solid fa-globe"></i></span>
            <span class="quick-access-tile__label">Portal turnos</span>
        </a>
    </div>
</x-admin.card>
@endsection
