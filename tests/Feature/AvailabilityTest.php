<?php

use App\Models\Car;
use App\Models\Client;
use App\Models\Rental;
use App\Services\RentalService;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;
use function Pest\Laravel\post;

it('detects overlaps including touching boundaries', function () {
    $car = Car::factory()->create();
    $rental = Rental::factory()->for($car)->create([
        'start_date' => daysFromNow(10),
        'end_date' => daysFromNow(15),
        'status' => 'reserved',
    ]);

    $svc = app(RentalService::class);

    expect($svc->conflictsFor($car->id, daysFromNow(15), daysFromNow(20))->pluck('id')->all())->toBe([$rental->id])
        ->and($svc->conflictsFor($car->id, daysFromNow(1), daysFromNow(10))->pluck('id')->all())->toBe([$rental->id])
        ->and($svc->conflictsFor($car->id, daysFromNow(16), daysFromNow(20)))->toBeEmpty();
});

it('ignores cancelled and completed rentals', function () {
    $car = Car::factory()->create();
    Rental::factory()->for($car)->cancelled()->create(['start_date' => daysFromNow(10), 'end_date' => daysFromNow(15)]);
    Rental::factory()->for($car)->completed()->create(['start_date' => daysFromNow(10), 'end_date' => daysFromNow(15)]);

    expect(app(RentalService::class)->conflictsFor($car->id, daysFromNow(10), daysFromNow(15)))->toBeEmpty();
});

it('ignores own rental when updating', function () {
    $rental = Rental::factory()->create([
        'start_date' => daysFromNow(10),
        'end_date' => daysFromNow(15),
        'status' => 'reserved',
    ]);

    expect(app(RentalService::class)->conflictsFor($rental->car_id, daysFromNow(10), daysFromNow(15), $rental->id))->toBeEmpty();
});

it('serves json availability to staff and 401 to guests', function () {
    $car = Car::factory()->create();
    Rental::factory()->for($car)->create([
        'start_date' => daysFromNow(10),
        'end_date' => daysFromNow(15),
        'status' => 'reserved',
    ]);

    $url = '/availability?car_id='.$car->id.'&start_date='.daysFromNow(12).'&end_date='.daysFromNow(20);

    getJson($url)->assertStatus(401);

    actingAs(managerUser())->getJson($url)
        ->assertOk()
        ->assertJsonPath('available', false)
        ->assertJsonCount(1, 'conflicts');

    actingAs(managerUser())->getJson('/availability?car_id='.$car->id.'&start_date='.daysFromNow(16).'&end_date='.daysFromNow(20))
        ->assertOk()
        ->assertJsonPath('available', true)
        ->assertJsonCount(0, 'conflicts');
});

it('rejects overlapping creation and rolls back', function () {
    $car = Car::factory()->create();
    Rental::factory()->for($car)->create([
        'start_date' => daysFromNow(10),
        'end_date' => daysFromNow(15),
        'status' => 'reserved',
    ]);
    $client = Client::factory()->create();

    actingAs(managerUser())->post('/rentals', [
        'car_id' => $car->id,
        'client_id' => $client->id,
        'start_date' => daysFromNow(12),
        'end_date' => daysFromNow(20),
    ])->assertSessionHasErrors('car_id');

    expect(Rental::count())->toBe(1);
});