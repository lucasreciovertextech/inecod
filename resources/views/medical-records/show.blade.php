@extends('layouts.admin')

@section('title', 'Historia clínica #'.$record->id)

@section('content')
<x-admin.page-header
    :title="'Historia clínica #'.$record->id"
    :description="$record->patient?->fullName()"
>
    <x-slot:actions>
        @if($record->patient)
            <a href="{{ route('patients.expediente', ['patient' => $record->patient, 'tab' => 'historia']) }}" class="btn-admin-ghost">
                <i class="fa-solid fa-folder-open"></i>
                Expediente del paciente
            </a>
            <a href="{{ route('patients.show', $record->patient) }}" class="btn-admin-ghost">
                <i class="fa-solid fa-user"></i>
                Ficha del paciente
            </a>
        @endif
        @can('update', $record)
            <a href="{{ route('medical-records.edit', $record) }}" class="btn-admin">
                <i class="fa-solid fa-pen-to-square"></i>
                Editar
            </a>
        @endcan
    </x-slot:actions>
</x-admin.page-header>

@if($record->patient)
    @include('patients.partials.ficha-summary', ['patient' => $record->patient])
@endif

<x-admin.card title="Detalle de la historia">
    @include('patients.partials.medical-record-detail')
</x-admin.card>
@endsection
