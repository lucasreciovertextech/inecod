@extends('layouts.admin')

@section('title', 'Médicos')

@section('content')
<x-admin.page-header title="Médicos" description="Profesionales y horarios">
    <x-slot:actions>
        @can('create', App\Models\User::class)
            <a href="{{ route('doctors.create') }}" class="btn-admin">
                <i class="fa-solid fa-plus"></i>
                Nuevo médico
            </a>
        @endcan
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card :padding="false" title="Listado de médicos">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Apellido y nombre</th>
                    <th>Especialidad</th>
                    <th>Categoría</th>
                    <th>Turno (min)</th>
                    <th>Días</th>
                    <th class="col-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                    <tr>
                        <td>{{ $doctor->listName() }}</td>
                        <td>{{ $doctor->doctorData?->specialty?->name ?? '—' }}</td>
                        <td>{{ $doctor->doctorData?->category?->name ?? '—' }}</td>
                        <td>{{ $doctor->doctorData?->shift_time ?? '—' }}</td>
                        <td>{{ $doctor->workingDays->count() }}</td>
                        <td class="col-actions">
                            @include('doctors.partials.row-actions', ['doctor' => $doctor])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-inecod-black/50">No hay médicos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.card>
@endsection
