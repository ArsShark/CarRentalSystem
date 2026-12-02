<?php

use App\Models\Car;
use App\Models\Client;
use App\Models\Rental;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('redirects guests from private sections but opens catalog', function () {
    get('/rentals')->assertRedirect('/login');
    get('/clients')->assertRedirect('/login');
    get('/dashboard')->assertRedirect('/login');
    get('/cars')->assertOk();
});

it('lets manager create cars but not delete them', function () {
    $car = Car::factory()->create();

    actingAs(managerUser())->delete("/cars/{$car->id}")->assertForbidden();
    expect(Car::find($car->id))->not->toBeNull();

    actingAs(adminUser())->delete("/cars/{$car->id}")->assertRedirect();
    expect(Car::find($car->id))->toBeNull();
});

it('restricts cancel to admin', function () {
    $rental = Rental::factory()->create(['status' => 'reserved']);

    actingAs(managerUser())->post("/rentals/{$rental->id}/status", ['status' => 'cancelled'])->assertForbidden();
    actingAs(adminUser())->post("/rentals/{$rental->id}/status", ['status' => 'cancelled'])->assertRedirect();

    expect($rental->fresh()->status)->toBe('cancelled');
});

it('blocks manager from service writes via admin middleware', function () {
    actingAs(managerUser())->get('/services/create')->assertForbidden();
    actingAs(adminUser())->get('/services/create')->assertOk();
});

it('protects client with rental history from deletion', function () {
    $rental = Rental::factory()->create();

    actingAs(adminUser())->delete("/clients/{$rental->client_id}")
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(Client::find($rental->client_id))->not->toBeNull();
});