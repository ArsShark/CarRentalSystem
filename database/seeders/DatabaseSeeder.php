<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Client;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Администратор',
            'email' => 'admin@car-rental.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $manager = User::factory()->create([
            'name' => 'Иван Петров',
            'email' => 'manager@car-rental.test',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        $cars = Car::factory()->count(12)->create();
        Car::factory()->maintenance()->create();

        $clients = Client::factory()->count(10)->create();

        $services = collect([
            ['name' => 'Детское кресло', 'price' => 5.00],
            ['name' => 'GPS-навигатор', 'price' => 8.00],
            ['name' => 'Полная страховка', 'price' => 15.00],
            ['name' => 'Дополнительные помошники', 'price' => 10.00],
        ])->map(fn (array $item) => Service::create($item));

        $scenario = [
            ['status' => 'completed', 'start' => '-25 days', 'end' => '-20 days'],
            ['status' => 'completed', 'start' => '-18 days', 'end' => '-12 days'],
            ['status' => 'completed', 'start' => '-10 days', 'end' => '-6 days'],
            ['status' => 'active',    'start' => '-2 days',  'end' => '+3 days'],
            ['status' => 'reserved',  'start' => '+5 days',  'end' => '+9 days'],
            ['status' => 'cancelled', 'start' => '-15 days', 'end' => '-11 days'],
        ];

        foreach ($scenario as $i => $row) {
            $car = $cars[$i];
            $start = now()->modify($row['start'])->startOfDay();
            $end = now()->modify($row['end'])->startOfDay();
            $days = (int) $start->diffInDays($end) + 1;

            $picked = $services->random(fake()->numberBetween(1, 2));

            $rental = Rental::create([
                'car_id' => $car->id,
                'client_id' => $clients[$i]->id,
                'user_id' => $manager->id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'total_cost' => $days * $car->price_per_day + $picked->sum('price'),
                'status' => $row['status'],
            ]);

            $rental->services()->attach(
                $picked->mapWithKeys(fn (Service $s) => [$s->id => ['price' => $s->price]])->all()
            );

            $rental->contract()->create([
                'terms' => "Договор аренды №{$rental->id}\n"
                    . "Автомобиль: {$car->brand} {$car->model}\n"
                    . "Срок: {$start->toDateString()} — {$end->toDateString()}\n"
                    . "Стоимость: {$rental->total_cost} руб.\n"
                    . "Условия: возврат с полным баком, без курения, пробег без ограничений.",
            ]);

            if ($row['status'] === 'active') {
                $car->update(['status' => 'rented']);
            }
        }
    }
}