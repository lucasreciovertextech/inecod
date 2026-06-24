@extends('layouts.admin')

@section('title', 'Estudios')

@section('content')
<x-admin.page-header title="Estudios" description="Estudios y prácticas de pacientes.">
    <x-slot:actions>
        <a href="{{ route('studies.create') }}" class="btn-admin">
            <i class="fa-solid fa-plus"></i>
            Nuevo estudio
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card :padding="false" title="Listado de estudios">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Práctica</th>
                    <th>Fecha</th>
                    <th class="col-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($studies as $study)
                    <tr>
                        <td>{{ $study->patient?->fullName() }}</td>
                        <td>{{ $study->practice?->name ?? '—' }}</td>
                        <td>{{ $study->date?->format('d/m/Y') ?? '—' }}</td>
                        <td class="col-actions">
                            <x-admin.row-actions>
                                <x-admin.row-action
                                    :href="route('studies.show', $study)"
                                    variant="expediente"
                                    icon="fa-folder-open"
                                    title="Ver estudio"
                                />
                                @if($study->patient)
                                    <x-admin.row-action
                                        :href="route('patients.expediente', $study->patient)"
                                        variant="secondary"
                                        icon="fa-folder"
                                        title="Ver expediente"
                                    />
                                @endif
                                <x-admin.row-action
                                    :href="route('studies.edit', $study)"
                                    variant="edit"
                                    icon="fa-pen-to-square"
                                    title="Editar estudio"
                                />
                            </x-admin.row-actions>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-inecod-black/50">No hay estudios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($studies->hasPages())
        <div class="border-t border-inecod-blue/20 px-4 py-3 sm:px-6">
            {{ $studies->links() }}
        </div>
    @endif
</x-admin.card>
@endsection
