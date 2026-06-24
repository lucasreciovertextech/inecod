<x-admin.card class="mb-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
        <h3 class="text-sm font-bold text-inecod-navy">Historia clínica #{{ $record->id }}</h3>
        <span class="text-xs font-medium text-slate-500">
            Actualizada {{ $record->updated_at?->format('d/m/Y H:i') }}
        </span>
    </div>

    @include('patients.partials.medical-record-detail')

    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-200 pt-4">
        <a href="{{ route('medical-records.show', $record) }}" class="btn-admin-ghost text-sm">
            <i class="fa-solid fa-eye"></i>
            Ver detalle
        </a>
        @can('update', $record)
            <a href="{{ route('medical-records.edit', $record) }}" class="btn-admin-ghost text-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                Editar
            </a>
        @endcan
    </div>
</x-admin.card>
