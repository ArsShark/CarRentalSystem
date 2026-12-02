<?php

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

function carPayload(array $extra = []): array
{
    return array_merge([
        'brand' => 'Test', 'model' => 'Car', 'year' => 2020,
        'color' => 'белый', 'price_per_day' => 50, 'status' => 'available',
    ], $extra);
}

it('stores car photo on public disk', function () {
    Storage::fake('public');

    actingAs(managerUser())->post('/cars', carPayload([
        'image' => UploadedFile::fake()->image('photo.jpg'),
    ]))->assertRedirect();

    Storage::disk('public')->assertExists(Car::first()->image);
});

it('rejects wrong mime and oversize photo', function () {
    Storage::fake('public');

    actingAs(managerUser())->post('/cars', carPayload([
        'image' => UploadedFile::fake()->create('doc.txt', 10),
    ]))->assertSessionHasErrors('image');

    actingAs(managerUser())->post('/cars', carPayload([
        'image' => UploadedFile::fake()->image('big.jpg')->size(3000),
    ]))->assertSessionHasErrors('image');
});

it('uploads and replaces contract signature on s3-fake', function () {
    Storage::fake('s3-fake');
    $rental = Rental::factory()->create();
    $contract = $rental->contract()->create(['terms' => 'test']);

    actingAs(managerUser())->put("/contracts/{$contract->id}", [
        'terms' => 'test',
        'signature' => UploadedFile::fake()->image('sign.png'),
    ])->assertRedirect();

    $contract->refresh();
    expect($contract->signature_path)->not->toBeNull()
        ->and($contract->signed_at)->not->toBeNull();
    Storage::disk('s3-fake')->assertExists($contract->signature_path);

    $old = $contract->signature_path;
    actingAs(managerUser())->put("/contracts/{$contract->id}", [
        'terms' => 'test',
        'signature' => UploadedFile::fake()->create('scan.pdf', 100),
    ])->assertRedirect();

    $contract->refresh();
    Storage::disk('s3-fake')->assertMissing($old);
    Storage::disk('s3-fake')->assertExists($contract->signature_path);
});