@extends('layouts.admin')

@section('title', 'Nuevo médico')

@section('content')
<x-admin.page-header title="Nuevo médico">
    <x-slot:actions>
        <a href="{{ route('doctors.index') }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('doctors.store') }}" class="admin-crud-form">
        @csrf
        @include('doctors.partials.form', ['doctor' => null])
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Crear
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
