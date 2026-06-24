<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::query()->where('active', true)->first();
echo "User: {$user->email}\n";

$doctor = App\Models\User::query()->find(8);
$slots = app(App\Services\AppointmentAvailabilityService::class)
    ->availableSlots($doctor, now()->next('Tuesday'));
echo "Slots for doctor 8: {$slots->count()}\n";

$specialties = App\Models\Specialty::query()
    ->whereHas('doctorData.doctor', fn ($q) => $q->active()->doctors())
    ->count();
echo "Specialties with doctors: {$specialties}\n";

echo "is_legacy column: ".(Illuminate\Support\Facades\Schema::hasColumn('appointments', 'is_legacy') ? 'yes' : 'no')."\n";
