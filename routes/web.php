<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PublicSite\BookingController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\SurgeryController;
use App\Models\Patient;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/turnos');

Route::prefix('turnos')->name('public.booking.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::post('/identificacion', [BookingController::class, 'verify'])->name('verify');
    Route::get('/seleccion', [BookingController::class, 'select'])->name('select');
    Route::get('/especialidades/{specialty}/medicos', [BookingController::class, 'doctors'])->name('doctors');
    Route::get('/medicos/{doctor}', [BookingController::class, 'schedule'])->name('schedule');
    Route::get('/medicos/{doctor}/dias', [BookingController::class, 'days'])->name('days');
    Route::get('/medicos/{doctor}/slots', [BookingController::class, 'slots'])->name('slots');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/confirmacion/{appointment}', [BookingController::class, 'confirmation'])->name('confirmation');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/appointments/days', [AppointmentController::class, 'days'])->name('appointments.days');
    Route::get('/appointments/slots', [AppointmentController::class, 'slots'])->name('appointments.slots');
    Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store', 'edit', 'update']);

    Route::get('patients/{patient}/expediente', [PatientController::class, 'expediente'])->name('patients.expediente');
    Route::get('patients/{patient}/medical-records', fn (Patient $patient) => redirect()->route('patients.expediente', $patient))->name('patients.medical-records');
    Route::resource('patients', PatientController::class);

    Route::resource('doctors', DoctorController::class)->except(['destroy']);

    Route::resource('medical-records', MedicalRecordController::class)->except(['destroy']);
    Route::resource('studies', StudyController::class)->except(['destroy']);
    Route::resource('surgeries', SurgeryController::class)->except(['destroy']);

    Route::prefix('catalogs')->name('catalogs.')->group(function () {
        foreach (array_keys(config('catalogs')) as $type) {
            Route::get($type, [CatalogController::class, 'index'])->name("{$type}.index");
            Route::get("{$type}/create", [CatalogController::class, 'create'])->name("{$type}.create");
            Route::post($type, [CatalogController::class, 'store'])->name("{$type}.store");
            Route::get("{$type}/{id}/edit", [CatalogController::class, 'edit'])->name("{$type}.edit");
            Route::put("{$type}/{id}", [CatalogController::class, 'update'])->name("{$type}.update");
            Route::delete("{$type}/{id}", [CatalogController::class, 'destroy'])->name("{$type}.destroy");
        }
    });
});
