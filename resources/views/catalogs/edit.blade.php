@extends('layouts.admin')

@section('title', 'Editar ' . $config['label'])

@section('content')
<x-admin.page-header :title="'Editar ' . strtolower($config['label'])">
    <x-slot:actions>
        <a href="{{ route('catalogs.'.$type.'.index') }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('catalogs.'.$type.'.update', $item->id) }}" class="admin-crud-form">
        @csrf @method('PUT')
        <div>
            <label for="name" class="form-label">Nombre</label>
            <input class="form-input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $item->name) }}" required>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin">
                <i class="fa-solid fa-check"></i>
                Actualizar
            </button>
        </div>
    </form>
</x-admin.card>
@endsection
