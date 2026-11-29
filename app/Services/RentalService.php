<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalService
{
    public function isAvailable(Car $car, string $start, string $end, ?int $ignoreRentalId = null): bool
    {
        return ! $car->rentals()
            ->whereIn('status', ['reserved', 'active'])
            ->when($ignoreRentalId, fn ($query) => $query->whereKeyNot($ignoreRentalId))
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->exists();
    }

    public function calculateCost(Car $car, string $start, string $end, array $serviceIds = []): array
    {
        $days = (int) Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1;
        $services = Service::whereIn('id', $serviceIds)->get();

        $base = round($days * (float) $car->price_per_day, 2);
        $servicesTotal = round($services->sum('price'), 2);

        return [
            'days' => $days,
            'base' => $base,
            'services_total' => $servicesTotal,
            'total' => round($base + $servicesTotal, 2),
            'services' => $services,
        ];
    }

    public function create(array $data, User $user): Rental
    {
        return DB::transaction(function () use ($data, $user) {
            $car = Car::findOrFail($data['car_id']);

            if (! $this->isAvailable($car, $data['start_date'], $data['end_date'])) {
                throw ValidationException::withMessages([
                    'start_date' => 'Автомобиль занят в выбранные даты.',
                ]);
            }

            $cost = $this->calculateCost($car, $data['start_date'], $data['end_date'], $data['services'] ?? []);

            $rental = Rental::create([
                'car_id' => $car->id,
                'client_id' => $data['client_id'],
                'user_id' => $user->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_cost' => $cost['total'],
                'status' => 'reserved',
            ]);

            $rental->services()->attach(
                $cost['services']->mapWithKeys(fn (Service $s) => [$s->id => ['price' => $s->price]])->all()
            );

            $rental->contract()->create([
                'terms' => $this->buildTerms($rental, $car, $cost),
            ]);

            return $rental;
        });
    }

    public function updateDetails(Rental $rental, array $data): Rental
    {
        if ($rental->status !== 'reserved') {
            throw ValidationException::withMessages([
                'status' => 'Редактировать даты и услуги можно только у брони.',
            ]);
        }

        return DB::transaction(function () use ($rental, $data) {
            $car = $rental->car;

            if (! $this->isAvailable($car, $data['start_date'], $data['end_date'], $rental->id)) {
                throw ValidationException::withMessages([
                    'start_date' => 'Автомобиль занят в выбранные даты.',
                ]);
            }

            $cost = $this->calculateCost($car, $data['start_date'], $data['end_date'], $data['services'] ?? []);

            $rental->update([
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_cost' => $cost['total'],
            ]);

            $rental->services()->sync(
                $cost['services']->mapWithKeys(fn (Service $s) => [$s->id => ['price' => $s->price]])->all()
            );

            $rental->contract->update(['terms' => $this->buildTerms($rental, $car, $cost)]);

            return $rental;
        });
    }

    public function changeStatus(Rental $rental, string $status): Rental
    {
        $allowed = [
            'reserved' => ['active', 'cancelled'],
            'active' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (! in_array($status, $allowed[$rental->status], true)) {
            throw ValidationException::withMessages([
                'status' => "Недопустимый переход: {$rental->status} → {$status}.",
            ]);
        }

        if ($status === 'active' && $rental->car->status === 'maintenance') {
            throw ValidationException::withMessages([
                'status' => 'Автомобиль на обслуживании — выдать его нельзя.',
            ]);
        }

        return DB::transaction(function () use ($rental, $status) {
            $rental->update(['status' => $status]);
            $this->syncCarStatus($rental);

            return $rental;
        });
    }

    private function syncCarStatus(Rental $rental): void
    {
        $car = $rental->car;

        if ($car->status === 'maintenance') {
            return;
        }

        $hasActive = $car->rentals()->where('status', 'active')->exists();

        $car->update(['status' => $hasActive ? 'rented' : 'available']);
    }

    private function buildTerms(Rental $rental, Car $car, array $cost): string
    {
        $servicesLine = $cost['services']->isEmpty()
            ? 'без дополнительных услуг'
            : $cost['services']->pluck('name')->implode(', ');

        return "Договор аренды №{$rental->id}\n"
            . "Автомобиль: {$car->brand} {$car->model}\n"
            . "Срок: {$rental->start_date->format('d.m.Y')} — {$rental->end_date->format('d.m.Y')} ({$cost['days']} дн.)\n"
            . "Услуги: {$servicesLine}\n"
            . "Стоимость: {$cost['total']} руб. (база {$cost['base']} + услуги {$cost['services_total']})\n"
            . "Условия: возврат с полным баком, без курения, пробег без ограничений.";
    }
}