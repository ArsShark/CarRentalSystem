<?php

use App\Models\Car;
use App\Models\Client;
use App\Models\Rental;
use App\Models\Service;
use App\Services\RentalService;
use Illuminate\Validation\ValidationException;

it('calculates inclusive days plus services and creates contract', function () {
    $car = Car::factory()->create(['price_per_day' => 100]);
    $client = Client::factory()->create();
    $s1 = Service::factory()->create(['price' => 5]);
    $s2 = Service::factory()->create(['price' => 8]);

    $rental = app(RentalService::class)->create([
        'car_id' => $car->id,
        'client_id' => $client->id,
        'start_date' => daysFromNow(1),
        'end_date' => daysFromNow(5),
        'services' => [$s1->id, $s2->id],
    ], managerUser());

    expect((float) $rental->total_cost)->toBe(513.0)
        ->and($rental->services->pluck('pivot.price')->map(fn ($p) => (float) $p)->all())->toBe([5.0, 8.0])
        ->and($rental->contract)->not->toBeNull()
        ->and($rental->contract->terms)->toContain('5 дн.');
});

it('keeps price snapshot after service price change', function () {
    $car = Car::factory()->create(['price_per_day' => 100]);
    $service = Service::factory()->create(['price' => 8]);

    $rental = app(RentalService::class)->create([
        'car_id' => $car->id,
        'client_id' => Client::factory()->create()->id,
        'start_date' => daysFromNow(1),
        'end_date' => daysFromNow(2),
        'services' => [$service->id],
    ], managerUser());

    $totalBefore = (float) $rental->total_cost;
    $service->update(['price' => 99]);
    $rental->refresh()->load('services');

    expect((float) $rental->services->first()->pivot->price)->toBe(8.0)
        ->and((float) $rental->total_cost)->toBe($totalBefore);
});

it('syncs car status with rental status', function () {
    $rental = Rental::factory()->create(['status' => 'reserved']);
    $svc = app(RentalService::class);

    $svc->changeStatus($rental, 'active');
    expect($rental->fresh()->status)->toBe('active')
        ->and($rental->car->fresh()->status)->toBe('rented');

    $svc->changeStatus($rental, 'completed');
    expect($rental->car->fresh()->status)->toBe('available');
});

it('forbids forbidden transitions', function () {
    $rental = Rental::factory()->completed()->create();

    app(RentalService::class)->changeStatus($rental, 'active');
})->throws(ValidationException::class);