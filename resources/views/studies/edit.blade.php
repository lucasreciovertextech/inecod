@extends('layouts.admin')

@section('title', 'Editar estudio')

@section('content')
@php
    $backUrl = $study->patient
        ? route('patients.expediente', ['patient' => $study->patient, 'tab' => 'estudios'])
        : route('studies.show', $study);
@endphp
<x-admin.page-header title="Editar estudio">
    <x-slot:actions>
        <a href="{{ $backUrl }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('studies.update', $study) }}" enctype="multipart/form-data" class="admin-crud-form">
        @csrf @method('PUT')
        @include('studies.partials.form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Actualizar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
