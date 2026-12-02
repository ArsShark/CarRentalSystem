<?php

use App\Models\Client;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

it('registers with manager role and logs in', function () {
    post('/register', [
        'name' => 'Test', 'email' => 't@t.test',
        'password' => 'password1', 'password_confirmation' => 'password1',
    ])->assertRedirect();

    expect(User::where('email', 't@t.test')->first()->role)->toBe('manager');
    $this->assertAuthenticated();
});

it('rejects duplicate passport but allows own record update', function () {
    $a = Client::factory()->create(['passport' => 'AB1234567']);
    Client::factory()->create();

    actingAs(managerUser())->post('/clients', [
        'full_name' => 'Дубль', 'passport' => 'AB1234567',
        'phone' => '+375291111111', 'license_number' => 'XX 999999',
    ])->assertSessionHasErrors('passport');

    actingAs(managerUser())->put("/clients/{$a->id}", [
        'full_name' => $a->full_name, 'passport' => 'AB1234567',
        'phone' => $a->phone, 'license_number' => $a->license_number,
    ])->assertRedirect();
});