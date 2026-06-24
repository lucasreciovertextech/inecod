<x-admin.row-actions>
    <x-admin.row-action
        :href="route('doctors.show', $doctor)"
        variant="expediente"
        icon="fa-eye"
        title="Ver médico"
    />
    @can('update', $doctor)
        <x-admin.row-action
            :href="route('doctors.edit', $doctor)"
            variant="edit"
            icon="fa-pen-to-square"
            title="Editar médico"
        />
    @endcan
</x-admin.row-actions>
