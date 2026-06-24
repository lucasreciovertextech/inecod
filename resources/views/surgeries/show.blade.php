@extends('layouts.admin')

@section('title', 'Cirugía')

@section('content')
<x-admin.page-header :title="'Cirugía — ' . $surgery->patient?->fullName()" :description="$surgery->surgery_date?->format('d/m/Y') ?? 'Sin fecha'">
    <x-slot:actions>
        @if($surgery->patient)
            <a href="{{ route('patients.expediente', ['patient' => $surgery->patient, 'tab' => 'cirugias']) }}" class="btn-admin-ghost">
                <i class="fa-solid fa-folder-open"></i>
                Expediente
            </a>
        @endif
        <a href="{{ route('surgeries.edit', $surgery) }}" class="btn-admin-ghost">
            <i class="fa-solid fa-pen"></i>
            Editar
        </a>
    </x-slot:actions>
</x-admin.page-header>

@foreach(['preop_diagnosis'=>'Diagnóstico preoperatorio','protocol'=>'Protocolo','evolution'=>'Evolución'] as $field => $label)
    @if($surgery->{$field})
        <x-admin.card :title="$label" class="mb-6">
            <p class="text-sm text-inecod-black/80 whitespace-pre-line">{{ $surgery->{$field} }}</p>
        </x-admin.card>
    @endif
@endforeach
@endsection
