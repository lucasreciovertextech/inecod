@extends('layouts.admin')

@section('title', $config['label'])

@section('content')
<x-admin.page-header :title="$config['label']">
    <x-slot:actions>
        <a href="{{ route('catalogs.'.$type.'.create') }}" class="btn-admin">
            <i class="fa-solid fa-plus"></i>
            Nuevo
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card :padding="false" :title="'Listado de ' . strtolower($config['label'])">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th class="col-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    @php
                        $inUse = collect($config['usage_relations'] ?? [])
                            ->contains(fn ($relation) => ($item->{Illuminate\Support\Str::snake($relation) . '_count'} ?? 0) > 0);
                        $deleteLabel = $config['has_active'] ? 'Desactivar' : 'Eliminar';
                        $deleteIcon = $config['has_active'] ? 'fa-ban' : 'fa-trash';
                    @endphp
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td class="col-actions">
                            <x-admin.row-actions>
                                <x-admin.row-action
                                    :href="route('catalogs.'.$type.'.edit', $item->id)"
                                    variant="edit"
                                    icon="fa-pen-to-square"
                                    title="Editar"
                                />
                                @if ($inUse)
                                    <span
                                        class="btn-row-action btn-row-action--danger cursor-not-allowed opacity-40"
                                        title="No se puede {{ strtolower($deleteLabel) }}: está en uso"
                                    >
                                        <i class="fa-solid {{ $deleteIcon }} text-xs"></i>
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('catalogs.'.$type.'.destroy', $item->id) }}" onsubmit="return confirm('¿{{ $deleteLabel }} este registro?')">
                                        @csrf @method('DELETE')
                                        <x-admin.row-action
                                            type="submit"
                                            variant="danger"
                                            :icon="$deleteIcon"
                                            :title="$deleteLabel"
                                        />
                                    </form>
                                @endif
                            </x-admin.row-actions>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-8 text-center text-inecod-black/50">No hay registros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($items->hasPages())
        <div class="border-t border-inecod-blue/20 px-4 py-3 sm:px-6">
            {{ $items->links() }}
        </div>
    @endif
</x-admin.card>
@endsection
