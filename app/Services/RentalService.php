<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalService
{
    public function conflictsFor(int $carId, string $startDate, string $endDate, ?int $ignoreRentalId = null): Collection
    {
        return Rental::query()
            ->where('car_id', $carId)
            ->whereIn('status', ['reserved', 'active'])
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->when($ignoreRentalId, fn ($query) => $query->where('id', '!=', $ignoreRentalId))
            ->get();
    }

    public function create(array $data, User $user): Rental
    {
        return DB::transaction(function () use ($data, $user) {
            $car = Car::findOrFail($data['car_id']);

            $this->assertAvailable($car->id, $data['start_date'], $data['end_date']);

            [$days, $base, $servicesSum, $total] = $this->calculate(
                $car, $data['start_date'], $data['end_date'], $data['services'] ?? []
            );

            $rental = Rental::create([
                'car_id' => $car->id,
                'client_id' => $data['client_id'],
                'user_id' => $user->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_cost' => $total,
                'status' => 'reserved',
            ]);

            $this->syncServices($rental, $data['services'] ?? []);

            $rental->contract()->create([
                'terms' => $this->buildTerms($rental, $car, $days, $base, $servicesSum, $total),
            ]);

            return $rental;
        });
    }

    public function updateDetails(Rental $rental, array $data): Rental
    {
        return DB::transaction(function () use ($rental, $data) {
            if ($rental->status !== 'reserved') {
                throw ValidationException::withMessages([
                    'status' => 'Редактировать можно только бронь.',
                ]);
            }

            $car = Car::findOrFail($data['car_id']);

            $this->assertAvailable($car->id, $data['start_date'], $data['end_date'], $rental->id);

            [$days, $base, $servicesSum, $total] = $this->calculate(
                $car, $data['start_date'], $data['end_date'], $data['services'] ?? []
            );

            $rental->update([
                'car_id' => $car->id,
                'client_id' => $data['client_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_cost' => $total,
            ]);

            $this->syncServices($rental, $data['services'] ?? []);

            $rental->contract?->update([
                'terms' => $this->buildTerms($rental, $car, $days, $base, $servicesSum, $total),
            ]);

            return $rental;
        });
    }

    public function changeStatus(Rental $rental, string $status): Rental
    {
        return DB::transaction(function () use ($rental, $status) {
            $allowed = [
                'reserved' => ['active', 'cancelled'],
                'active' => ['completed', 'cancelled'],
                'completed' => [],
                'cancelled' => [],
            ];

            if (! in_array($status, $allowed[$rental->status], true)) {
                throw ValidationException::withMessages([
                    'status' => "Переход {$rental->status} → {$status} запрещён.",
                ]);
            }

            $car = $rental->car;

            if ($status === 'active' && $car->status !== 'available') {
                throw ValidationException::withMessages([
                    'status' => 'Автомобиль сейчас недоступен (обслуживание или другая аренда).',
                ]);
            }

            $rental->update(['status' => $status]);

            if ($status === 'active') {
                $car->update(['status' => 'rented']);
            } elseif (in_array($status, ['completed', 'cancelled'], true)) {
                $car->update(['status' => 'available']);
            }

            return $rental;
        });
    }

    private function assertAvailable(int $carId, string $start, string $end, ?int $ignoreId = null): void
    {
        if ($this->conflictsFor($carId, $start, $end, $ignoreId)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'car_id' => 'Автомобиль занят в выбранные даты (пересечение с другой арендой).',
            ]);
        }
    }

    private function calculate(Car $car, string $start, string $end, array $serviceIds): array
    {
        $days = (int) Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1;
        $base = $days * (float) $car->price_per_day;
        $servicesSum = (float) Service::whereIn('id', $serviceIds)->sum('price');

        return [$days, $base, $servicesSum, $base + $servicesSum];
    }

    private function syncServices(Rental $rental, array $serviceIds): void
    {
        $payload = Service::whereIn('id', $serviceIds)->get()
            ->mapWithKeys(fn (Service $service) => [$service->id => ['price' => $service->price]])
            ->all();

        $rental->services()->sync($payload);
        $rental->load('services');
    }

    private function buildTerms(Rental $rental, Car $car, int $days, float $base, float $servicesSum, float $total): string
    {
        $names = $rental->services->pluck('name')->implode(', ') ?: 'без дополнительных услуг';
        $start = $rental->start_date->format('d.m.Y');
        $end = $rental->end_date->format('d.m.Y');

        return "Договор аренды №{$rental->id}\n"
            . "Автомобиль: {$car->brand} {$car->model}\n"
            . "Срок: {$start} — {$end} ({$days} дн.)\n"
            . "Услуги: {$names}\n"
            . 'Стоимость: ' . number_format($total, 2, '.', '') . ' руб. (база '
            . number_format($base, 2, '.', '') . ' + услуги '
            . number_format($servicesSum, 2, '.', '') . ")\n"
            . 'Условия: возврат с полным баком, без курения, пробег без ограничений.';
    }
}