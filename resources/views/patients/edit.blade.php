@extends('layouts.admin')

@section('title', 'Editar — '.$patient->fullName())

@section('content')
<x-admin.page-header
    title="Editar paciente"
    :description="$patient->fullName().' · DNI '.$patient->dni"
>
    <x-slot:actions>
        <a href="{{ route('patients.show', $patient) }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver a la ficha
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('patients.update', $patient) }}" class="admin-crud-form">
        @csrf @method('PUT')
        @include('patients.partials.form-fields')
        <div class="mt-8 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Actualizar paciente
            </button>
            <a href="{{ route('patients.show', $patient) }}" class="btn-admin-ghost">
                Cancelar
            </a>
        </div>
    </form>
</x-admin.card>
@endsection
