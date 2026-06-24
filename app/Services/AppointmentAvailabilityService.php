<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DayOfWeek;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

final class AppointmentAvailabilityService
{
    public function availableSlots(User $doctor, Carbon $date): Collection
    {
        $doctor->loadMissing('doctorData', 'workingDays');

        $shiftMinutes = $doctor->doctorData?->shift_time ?? 30;
        $dayOfWeek = DayOfWeek::fromCarbon($date);

        if ($dayOfWeek === null) {
            return collect();
        }

        $workingDay = $doctor->workingDays
            ->first(fn ($wd) => $wd->day_of_week === $dayOfWeek);

        if ($workingDay === null || ! $workingDay->start_time || ! $workingDay->end_time) {
            return collect();
        }

        $slots = $this->generateSlots(
            $date,
            $workingDay->start_time,
            $workingDay->end_time,
            $shiftMinutes
        );

        $booked = $this->bookedRanges($doctor->id, $date);

        return $slots->filter(function (array $slot) use ($booked): bool {
            foreach ($booked as $range) {
                if ($this->overlaps($slot['start'], $slot['end'], $range['start'], $range['end'])) {
                    return false;
                }
            }

            return true;
        })->values();
    }

    public function isSlotAvailable(User $doctor, Carbon $date, string $startTime, string $endTime): bool
    {
        $slots = $this->availableSlots($doctor, $date);

        return $slots->contains(fn (array $slot) => $slot['start'] === $startTime && $slot['end'] === $endTime);
    }

    public function availableDays(User $doctor, int $daysAhead = 60): Collection
    {
        return $this->schedulableDays($doctor, $daysAhead)
            ->filter(fn (array $day) => $day['slots_count'] > 0)
            ->values();
    }

    public function schedulableDays(User $doctor, int $daysAhead = 60): Collection
    {
        $doctor->loadMissing('doctorData', 'workingDays');

        $days = collect();
        $cursor = Carbon::today();
        $until = Carbon::today()->addDays($daysAhead);

        while ($cursor->lte($until)) {
            $dayOfWeek = DayOfWeek::fromCarbon($cursor);

            if ($dayOfWeek !== null && $this->workingHoursFor($doctor, $cursor) !== null) {
                $availableSlots = $this->availableSlots($doctor, $cursor);

                $days->push([
                    'date' => $cursor->toDateString(),
                    'label' => $cursor->locale('es')->isoFormat('ddd D/M'),
                    'weekday' => $cursor->locale('es')->isoFormat('dddd'),
                    'formatted' => $cursor->format('d/m/Y'),
                    'slots_count' => $availableSlots->count(),
                ]);
            }

            $cursor->addDay();
        }

        return $days;
    }

    public function workingHoursFor(User $doctor, Carbon $date): ?array
    {
        $doctor->loadMissing('workingDays');

        $dayOfWeek = DayOfWeek::fromCarbon($date);

        if ($dayOfWeek === null) {
            return null;
        }

        $workingDay = $doctor->workingDays
            ->first(fn ($wd) => $wd->day_of_week === $dayOfWeek);

        if ($workingDay === null || ! $workingDay->start_time || ! $workingDay->end_time) {
            return null;
        }

        return [
            'start' => Carbon::parse($workingDay->start_time)->format('H:i'),
            'end' => Carbon::parse($workingDay->end_time)->format('H:i'),
        ];
    }

    public function assertSobreturnoTime(User $doctor, Carbon $date, string $startTime, string $endTime): void
    {
        $hours = $this->workingHoursFor($doctor, $date);

        if ($hours === null) {
            throw ValidationException::withMessages([
                'appointment_date' => 'El médico no atiende en la fecha seleccionada.',
            ]);
        }

        if ($startTime < $hours['start'] || $endTime > $hours['end']) {
            throw ValidationException::withMessages([
                'appointment_start_time' => 'El horario del sobreturno debe estar dentro del horario de atención del médico.',
            ]);
        }
    }

    private function generateSlots(Carbon $date, string $start, string $end, int $minutes): Collection
    {
        $slots = collect();
        $cursor = Carbon::parse($date->toDateString().' '.$start);
        $limit = Carbon::parse($date->toDateString().' '.$end);

        while ($cursor->copy()->addMinutes($minutes)->lte($limit)) {
            $slotEnd = $cursor->copy()->addMinutes($minutes);
            $slots->push([
                'start' => $cursor->format('H:i'),
                'end' => $slotEnd->format('H:i'),
            ]);
            $cursor->addMinutes($minutes);
        }

        return $slots;
    }

    private function bookedRanges(int $doctorId, Carbon $date): Collection
    {
        return Appointment::query()
            ->blocking()
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date->toDateString())
            ->get()
            ->map(fn (Appointment $a) => [
                'start' => Carbon::parse($a->appointment_start_time)->format('H:i'),
                'end' => Carbon::parse($a->appointment_end_time)->format('H:i'),
            ]);
    }

    private function overlaps(string $aStart, string $aEnd, string $bStart, string $bEnd): bool
    {
        return $aStart < $bEnd && $bStart < $aEnd;
    }
}
