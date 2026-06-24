@extends('layouts.admin')

@section('title', 'Nueva cirugía')

@section('content')
@php
    $backUrl = $selectedPatient
        ? route('patients.expediente', ['patient' => $selectedPatient, 'tab' => 'cirugias'])
        : route('surgeries.index');
@endphp
<x-admin.page-header title="Nueva cirugía">
    <x-slot:actions>
        <a href="{{ $backUrl }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('surgeries.store') }}" class="admin-crud-form">
        @csrf
        @include('surgeries.partials.form', ['surgery' => (object) ['patient_id' => $selectedPatient ?? null]])
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Guardar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
