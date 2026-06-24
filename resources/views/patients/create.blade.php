@extends('layouts.admin')

@section('title', 'Nuevo paciente')

@section('content')
<x-admin.page-header title="Nuevo paciente" description="Complete la ficha para registrar un paciente.">
    <x-slot:actions>
        <a href="{{ route('patients.index') }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('patients.store') }}" class="admin-crud-form">
        @csrf
        @include('patients.partials.form-fields', ['patient' => null])
        <div class="mt-8 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-user-plus"></i>
                Guardar paciente
            </button>
            <a href="{{ route('patients.index') }}" class="btn-admin-ghost">
                Cancelar
            </a>
        </div>
    </form>
</x-admin.card>
@endsection
