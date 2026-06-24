@extends('layouts.admin')

@section('title', 'Historias clínicas')

@section('content')
<x-admin.page-header title="Historias clínicas" description="Registro de historias clínicas de pacientes.">
    <x-slot:actions>
        <a href="{{ route('medical-records.create') }}" class="btn-admin">
            <i class="fa-solid fa-plus"></i>
            Nueva historia
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card :padding="false" title="Listado de historias clínicas">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Apellido y nombre</th>
                    <th>Actualizado</th>
                    <th class="col-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>{{ $record->patient?->listName() ?? '—' }}</td>
                        <td>{{ $record->updated_at?->format('d/m/Y H:i') }}</td>
                        <td class="col-actions">
                            <x-admin.row-actions>
                                <x-admin.row-action
                                    :href="route('medical-records.show', $record)"
                                    variant="expediente"
                                    icon="fa-folder-open"
                                    title="Ver historia"
                                />
                                @if($record->patient)
                                    <x-admin.row-action
                                        :href="route('patients.expediente', $record->patient)"
                                        variant="secondary"
                                        icon="fa-folder"
                                        title="Ver expediente"
                                    />
                                @endif
                                <x-admin.row-action
                                    :href="route('medical-records.edit', $record)"
                                    variant="edit"
                                    icon="fa-pen-to-square"
                                    title="Editar historia"
                                />
                            </x-admin.row-actions>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-inecod-black/50">No hay historias clínicas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($records->hasPages())
        <div class="border-t border-inecod-blue/20 px-4 py-3 sm:px-6">
            {{ $records->links() }}
        </div>
    @endif
</x-admin.card>
@endsection
