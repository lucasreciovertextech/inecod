<x-admin.row-actions>
    <x-admin.row-action
        :href="route('patients.show', $patient)"
        variant="secondary"
        icon="fa-eye"
        title="Ver paciente"
    />
    <x-admin.row-action
        :href="route('patients.expediente', $patient)"
        variant="expediente"
        icon="fa-folder-open"
        title="Ver expediente"
    />
    @can('update', $patient)
        <x-admin.row-action
            :href="route('patients.edit', $patient)"
            variant="edit"
            icon="fa-pen-to-square"
            title="Editar paciente"
        />
    @endcan
</x-admin.row-actions>
