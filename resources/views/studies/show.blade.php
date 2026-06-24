@extends('layouts.admin')

@section('title', 'Estudio')

@section('content')
<x-admin.page-header :title="$study->practice?->name ?? 'Estudio'" :description="$study->patient?->fullName()">
    <x-slot:actions>
        @if($study->patient)
            <a href="{{ route('patients.expediente', ['patient' => $study->patient, 'tab' => 'estudios']) }}" class="btn-admin-ghost">
                <i class="fa-solid fa-folder-open"></i>
                Expediente
            </a>
        @endif
        <a href="{{ route('studies.edit', $study) }}" class="btn-admin-ghost">
            <i class="fa-solid fa-pen"></i>
            Editar
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card title="Datos del estudio" class="mb-6">
    <div class="detail-grid">
        <div class="detail-field">
            <p class="detail-field__label">Paciente</p>
            <p class="detail-field__value">{{ $study->patient?->fullName() }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Fecha</p>
            <p class="detail-field__value">{{ $study->date?->format('d/m/Y') ?? '—' }}</p>
        </div>
    </div>
    @if($study->description)
        <div class="detail-field mt-4">
            <p class="detail-field__label">Descripción</p>
            <p class="detail-field__value whitespace-pre-line">{{ $study->description }}</p>
        </div>
    @endif
</x-admin.card>

@if($study->attachments->count())
    <x-admin.card title="Adjuntos">
        <ul class="space-y-2 text-sm text-inecod-black/80">
            @foreach($study->attachments as $attachment)
                <li>{{ $attachment->data_file_name }} ({{ $attachment->data_content_type }})</li>
            @endforeach
        </ul>
    </x-admin.card>
@endif
@endsection
