<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Study;
use App\Models\User;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'stats' => [
                'patients' => Patient::query()->count(),
                'appointments_today' => Appointment::query()->current()
                    ->whereDate('appointment_date', today())
                    ->count(),
                'doctors' => User::query()->active()->doctors()->count(),
                'studies' => Study::query()->count(),
            ],
            'upcoming' => Appointment::query()
                ->current()
                ->with(['doctor.doctorData', 'patient'])
                ->whereDate('appointment_date', '>=', today())
                ->orderBy('appointment_date')
                ->orderBy('appointment_start_time')
                ->limit(10)
                ->get(),
        ]);
    }
}
