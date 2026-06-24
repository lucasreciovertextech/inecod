@extends('layouts.admin')

@section('title', 'Pacientes')

@section('content')
<x-admin.page-header title="Pacientes" description="Gestión de pacientes del consultorio.">
    <x-slot:actions>
        @can('create', App\Models\Patient::class)
            <a href="{{ route('patients.create') }}" class="btn-admin">
                <i class="fa-solid fa-plus"></i>
                Nuevo paciente
            </a>
        @endcan
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card class="mb-6">
    <form method="GET" class="filter-grid">
        <div class="md:col-span-9">
            <label for="q" class="form-label">Buscar</label>
            <input type="search" id="q" name="q" class="form-input" value="{{ request('q') }}" placeholder="Nombre, apellido o DNI">
        </div>
        <div class="md:col-span-3">
            <button type="submit" class="btn-admin w-full">
                <i class="fa-solid fa-magnifying-glass"></i>
                Buscar
            </button>
        </div>
    </form>
</x-admin.card>

<x-admin.card :padding="false" title="Listado de pacientes">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Apellido y nombre</th>
                    <th>Obra social</th>
                    <th class="col-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                    <tr>
                        <td>{{ $patient->dni }}</td>
                        <td>{{ $patient->listName() }}</td>
                        <td>{{ $patient->medicalInsurance?->name ?? '—' }}</td>
                        <td class="col-actions">
                            @include('patients.partials.row-actions', ['patient' => $patient])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-inecod-black/50">No hay pacientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($patients->hasPages())
        <div class="border-t border-inecod-blue/20 px-4 py-3 sm:px-6">
            {{ $patients->links() }}
        </div>
    @endif
</x-admin.card>
@endsection
