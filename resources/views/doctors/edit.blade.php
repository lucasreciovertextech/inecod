@extends('layouts.admin')

@section('title', 'Editar médico')

@section('content')
<x-admin.page-header title="Editar médico" :description="$doctor->fullName()">
    <x-slot:actions>
        <a href="{{ route('doctors.show', $doctor) }}" class="btn-admin-ghost">
            <i class="fa-solid fa-eye"></i>
            Ver ficha
        </a>
        <a href="{{ route('doctors.index') }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('doctors.update', $doctor) }}" class="admin-crud-form">
        @csrf @method('PUT')
        @include('doctors.partials.form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Guardar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
