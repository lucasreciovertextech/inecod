@extends('layouts.admin')

@section('title', 'Editar historia clínica')

@section('content')
@php
    $backUrl = $record->patient
        ? route('patients.expediente', ['patient' => $record->patient, 'tab' => 'historia'])
        : route('medical-records.show', $record);
@endphp
<x-admin.page-header title="Editar historia clínica">
    <x-slot:actions>
        <a href="{{ $backUrl }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('medical-records.update', $record) }}" class="admin-crud-form">
        @csrf @method('PUT')
        @include('medical-records.partials.form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Actualizar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
