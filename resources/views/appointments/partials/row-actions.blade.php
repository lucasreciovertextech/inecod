<x-admin.row-actions>
    @can('update', $appointment)
        <x-admin.row-action
            :href="route('appointments.edit', $appointment)"
            variant="edit"
            icon="fa-pen-to-square"
            title="Editar turno"
        />
    @endcan
    @if($appointment->patient)
        <x-admin.row-action
            :href="route('patients.show', $appointment->patient)"
            variant="expediente"
            icon="fa-eye"
            title="Ver paciente"
        />
        <x-admin.row-action
            :href="route('appointments.create', ['patient_id' => $appointment->patient->id, 'doctor_id' => $appointment->doctor_id])"
            variant="secondary"
            icon="fa-calendar-plus"
            title="Nuevo turno"
        />
    @endif
</x-admin.row-actions>
