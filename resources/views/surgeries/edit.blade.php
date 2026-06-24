@extends('layouts.admin')

@section('title', 'Editar cirugía')

@section('content')
@php
    $backUrl = $surgery->patient
        ? route('patients.expediente', ['patient' => $surgery->patient, 'tab' => 'cirugias'])
        : route('surgeries.show', $surgery);
@endphp
<x-admin.page-header title="Editar cirugía">
    <x-slot:actions>
        <a href="{{ $backUrl }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('surgeries.update', $surgery) }}" class="admin-crud-form">
        @csrf @method('PUT')
        @include('surgeries.partials.form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Actualizar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
