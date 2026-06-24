<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Auth\Support\AuthlogicHasher;
use App\Http\Requests\DoctorRequest;
use App\Models\Category;
use App\Models\DoctorData;
use App\Models\Specialty;
use App\Models\User;
use App\Models\WorkingDay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

final class DoctorController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $doctors = User::query()
            ->active()
            ->doctors()
            ->with(['doctorData.specialty', 'doctorData.category', 'workingDays'])
            ->doctorsAlphabetical()
            ->get();

        return view('doctors.index', compact('doctors'));
    }

    public function show(User $doctor): View
    {
        $this->authorize('view', $doctor);
        abort_unless($doctor->isDoctor(), 404);

        $doctor->load(['doctorData.specialty', 'doctorData.category', 'workingDays']);

        return view('doctors.show', compact('doctor'));
    }

    public function edit(User $doctor): View
    {
        $this->authorize('update', $doctor);
        abort_unless($doctor->isDoctor(), 404);

        $doctor->load(['doctorData', 'workingDays']);

        return view('doctors.edit', [
            'doctor' => $doctor,
            'specialties' => Specialty::query()->alphabetical()->get(),
            'categories' => Category::query()->active()->alphabetical()->get(),
        ]);
    }

    public function update(DoctorRequest $request, User $doctor): RedirectResponse
    {
        $this->authorize('update', $doctor);
        abort_unless($doctor->isDoctor(), 404);

        DB::transaction(function () use ($request, $doctor): void {
            $doctor->update([
                'email' => $request->string('email'),
                'first_name' => $request->string('first_name'),
                'last_name' => $request->string('last_name'),
            ]);

            DoctorData::query()->updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'first_name' => $request->string('first_name'),
                    'last_name' => $request->string('last_name'),
                    'specialty_id' => $request->input('specialty_id'),
                    'category_id' => $request->input('category_id'),
                    'shift_time' => $request->integer('shift_time'),
                    'phone' => $request->input('phone'),
                    'cell_phone' => $request->input('cell_phone'),
                    'consult_price' => $request->input('consult_price'),
                ]
            );

            WorkingDay::query()->where('doctor_id', $doctor->id)->delete();

            foreach ($request->input('working_days', []) as $day) {
                WorkingDay::query()->create([
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $day['day_of_week'],
                    'start_time' => $day['start_time'],
                    'end_time' => $day['end_time'],
                ]);
            }
        });

        return redirect()->route('doctors.index')->with('success', 'Médico actualizado.');
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('doctors.create', [
            'specialties' => Specialty::query()->alphabetical()->get(),
            'categories' => Category::query()->active()->alphabetical()->get(),
        ]);
    }

    public function store(DoctorRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $salt = Str::random(15);
        $password = AuthlogicHasher::encrypt('changeme123', $salt);

        $doctor = DB::transaction(function () use ($request, $salt, $password) {
            $doctor = User::query()->create([
                'email' => $request->string('email'),
                'first_name' => $request->string('first_name'),
                'last_name' => $request->string('last_name'),
                'type' => User::TYPE_DOCTOR,
                'role' => \App\Enums\UserRole::Doctor,
                'active' => true,
                'crypted_password' => $password,
                'password_salt' => $salt,
                'persistence_token' => Str::random(40),
                'single_access_token' => Str::random(40),
                'perishable_token' => Str::random(40),
            ]);

            DoctorData::query()->create([
                'doctor_id' => $doctor->id,
                'first_name' => $request->string('first_name'),
                'last_name' => $request->string('last_name'),
                'specialty_id' => $request->input('specialty_id'),
                'category_id' => $request->input('category_id'),
                'shift_time' => $request->integer('shift_time'),
                'phone' => $request->input('phone'),
                'cell_phone' => $request->input('cell_phone'),
                'consult_price' => $request->input('consult_price'),
            ]);

            foreach ($request->input('working_days', []) as $day) {
                WorkingDay::query()->create([
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $day['day_of_week'],
                    'start_time' => $day['start_time'],
                    'end_time' => $day['end_time'],
                ]);
            }

            return $doctor;
        });

        return redirect()->route('doctors.edit', $doctor)
            ->with('success', 'Médico creado. Contraseña inicial: changeme123');
    }
}
