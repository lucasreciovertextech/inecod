@extends('layouts.admin')

@section('title', 'Cirugías')

@section('content')
<x-admin.page-header title="Cirugías" description="Registro de cirugías de pacientes.">
    <x-slot:actions>
        <a href="{{ route('surgeries.create') }}" class="btn-admin">
            <i class="fa-solid fa-plus"></i>
            Nueva cirugía
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card :padding="false" title="Listado de cirugías">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Fecha</th>
                    <th class="col-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surgeries as $surgery)
                    <tr>
                        <td>{{ $surgery->patient?->fullName() }}</td>
                        <td>{{ $surgery->surgery_date?->format('d/m/Y') ?? '—' }}</td>
                        <td class="col-actions">
                            <x-admin.row-actions>
                                <x-admin.row-action
                                    :href="route('surgeries.show', $surgery)"
                                    variant="expediente"
                                    icon="fa-folder-open"
                                    title="Ver cirugía"
                                />
                                @if($surgery->patient)
                                    <x-admin.row-action
                                        :href="route('patients.expediente', $surgery->patient)"
                                        variant="secondary"
                                        icon="fa-folder"
                                        title="Ver expediente"
                                    />
                                @endif
                                <x-admin.row-action
                                    :href="route('surgeries.edit', $surgery)"
                                    variant="edit"
                                    icon="fa-pen-to-square"
                                    title="Editar cirugía"
                                />
                            </x-admin.row-actions>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-inecod-black/50">No hay cirugías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($surgeries->hasPages())
        <div class="border-t border-inecod-blue/20 px-4 py-3 sm:px-6">
            {{ $surgeries->links() }}
        </div>
    @endif
</x-admin.card>
@endsection
