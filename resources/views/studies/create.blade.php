@extends('layouts.admin')

@section('title', 'Nuevo estudio')

@section('content')
@php
    $backUrl = $selectedPatient
        ? route('patients.expediente', ['patient' => $selectedPatient, 'tab' => 'estudios'])
        : route('studies.index');
@endphp
<x-admin.page-header title="Nuevo estudio">
    <x-slot:actions>
        <a href="{{ $backUrl }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('studies.store') }}" enctype="multipart/form-data" class="admin-crud-form">
        @csrf
        @include('studies.partials.form', ['study' => (object) ['patient_id' => $selectedPatient ?? null]])
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Guardar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
