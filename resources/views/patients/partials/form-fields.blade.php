@php($patient = $patient ?? null)

<h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-inecod-navy">Datos personales</h3>
<div class="form-grid">
    <div>
        <label class="form-label" for="first_name">Nombre</label>
        <input class="form-input @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $patient?->first_name) }}" required>
        @error('first_name')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="last_name">Apellido</label>
        <input class="form-input @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $patient?->last_name) }}" required>
        @error('last_name')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="dni">DNI</label>
        <input class="form-input @error('dni') is-invalid @enderror" id="dni" name="dni" type="number" value="{{ old('dni', $patient?->dni) }}" required>
        @error('dni')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="document_type_id">Tipo de documento</label>
        <select class="form-input @error('document_type_id') is-invalid @enderror" id="document_type_id" name="document_type_id">
            <option value="">—</option>
            @foreach($documentTypes as $type)
                <option value="{{ $type->id }}" @selected(old('document_type_id', $patient?->document_type_id) == $type->id)>{{ $type->name }}</option>
            @endforeach
        </select>
        @error('document_type_id')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="sex">Sexo</label>
        <select class="form-input @error('sex') is-invalid @enderror" id="sex" name="sex">
            <option value="">—</option>
            @foreach(['Masculino', 'Femenino', 'Otro'] as $option)
                <option value="{{ $option }}" @selected(old('sex', $patient?->sex) === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error('sex')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="birth_date">Fecha de nacimiento</label>
        <input class="form-input @error('birth_date') is-invalid @enderror" type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $patient?->birth_date?->format('Y-m-d')) }}">
        @error('birth_date')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="marital_status_id">Estado civil</label>
        <select class="form-input @error('marital_status_id') is-invalid @enderror" id="marital_status_id" name="marital_status_id">
            <option value="">—</option>
            @foreach($maritalStatuses as $status)
                <option value="{{ $status->id }}" @selected(old('marital_status_id', $patient?->marital_status_id) == $status->id)>{{ $status->name }}</option>
            @endforeach
        </select>
        @error('marital_status_id')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="ocupation">Ocupación</label>
        <input class="form-input @error('ocupation') is-invalid @enderror" id="ocupation" name="ocupation" value="{{ old('ocupation', $patient?->ocupation) }}">
        @error('ocupation')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>

<h3 class="mb-4 mt-8 text-sm font-bold uppercase tracking-wide text-inecod-navy">Contacto</h3>
<div class="form-grid">
    <div>
        <label class="form-label" for="phone">Teléfono</label>
        <input class="form-input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $patient?->phone) }}">
        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="cell_phone">Celular</label>
        <input class="form-input @error('cell_phone') is-invalid @enderror" id="cell_phone" name="cell_phone" value="{{ old('cell_phone', $patient?->cell_phone) }}">
        @error('cell_phone')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="email">Email</label>
        <input class="form-input @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $patient?->email) }}">
        @error('email')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-grid__full">
        <label class="form-label" for="address">Dirección</label>
        <textarea class="form-input @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $patient?->address) }}</textarea>
        @error('address')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>

<h3 class="mb-4 mt-8 text-sm font-bold uppercase tracking-wide text-inecod-navy">Obra social</h3>
<div class="form-grid">
    <div>
        <label class="form-label" for="medical_insurance_id">Obra social</label>
        <select class="form-input @error('medical_insurance_id') is-invalid @enderror" id="medical_insurance_id" name="medical_insurance_id">
            <option value="">—</option>
            @foreach($medicalInsurances as $insurance)
                <option value="{{ $insurance->id }}" @selected(old('medical_insurance_id', $patient?->medical_insurance_id) == $insurance->id)>{{ $insurance->name }}</option>
            @endforeach
        </select>
        @error('medical_insurance_id')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="medical_insurance_number">Nº afiliado</label>
        <input class="form-input @error('medical_insurance_number') is-invalid @enderror" id="medical_insurance_number" name="medical_insurance_number" value="{{ old('medical_insurance_number', $patient?->medical_insurance_number) }}">
        @error('medical_insurance_number')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>
