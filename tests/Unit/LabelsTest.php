<?php

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Support\Carbon;

it('maps statuses to russian labels', function () {
    expect(Car::statusLabel('available'))->toBe('Доступен')
        ->and(Car::statusLabel('maintenance'))->toBe('На обслуживании')
        ->and(Rental::statusLabel('reserved'))->toBe('Бронь')
        ->and(Rental::statusLabel('cancelled'))->toBe('Отменена');
});

it('counts rental days inclusively', function () {
    $same = Carbon::parse('2026-12-01');
    expect((int) $same->diffInDays(Carbon::parse('2026-12-01')) + 1)->toBe(1)
        ->and((int) $same->diffInDays(Carbon::parse('2026-12-07')) + 1)->toBe(7);
});