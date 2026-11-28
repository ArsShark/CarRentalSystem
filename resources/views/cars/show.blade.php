@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->model)

@section('content')
<div class="grid gap-8 lg:grid-cols-2">
    <div>
        @if ($car->image)
            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}"
                 class="w-full rounded-lg object-cover">
        @else
            <div class="flex h-64 items-center justify-center rounded-lg bg-gray-100 text-gray-400">Нет фото</div>
        @endif
    </div>

    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold">{{ $car->brand }} {{ $car->model }}</h1>
            <x-status-badge :status="$car->status">{{ App\Models\Car::statusLabel($car->status) }}</x-status-badge>
        </div>

        <dl class="mt-4 space-y-1 text-gray-700">
            <div><dt class="inline font-medium">Год:</dt> <dd class="inline">{{ $car->year }}</dd></div>
            <div><dt class="inline font-medium">Цвет:</dt> <dd class="inline">{{ $car->color }}</dd></div>
            <div><dt class="inline font-medium">Цена:</dt> <dd class="inline">{{ $car->price_per_day }} руб./день</dd></div>
        </dl>

        <div class="mt-6 flex gap-3">
            @can('update', $car)
                <a href="{{ route('cars.edit', $car) }}"
                   class="rounded border border-indigo-600 px-4 py-2 text-indigo-600">Редактировать</a>
            @endcan
            @can('delete', $car)
                <form method="POST" action="{{ route('cars.destroy', $car) }}"
                      onsubmit="return confirm('Удалить автомобиль?')">
                    @csrf
                    @method('DELETE')
                    <x-button class="bg-red-600 hover:bg-red-700">Удалить</x-button>
                </form>
            @endcan
        </div>
    </div>
</div>

<h2 class="mb-3 mt-10 text-xl font-bold">История аренды</h2>
<table class="w-full bg-white text-left text-sm shadow">
    <thead class="bg-gray-100 text-gray-600">
        <tr>
            <th class="px-4 py-2">Клиент</th>
            <th class="px-4 py-2">Даты</th>
            <th class="px-4 py-2">Статус</th>
            <th class="px-4 py-2 text-right">Стоимость</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($car->rentals as $rental)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $rental->client->full_name }}</td>
                <td class="px-4 py-2">{{ $rental->start_date->format('d.m.Y') }} — {{ $rental->end_date->format('d.m.Y') }}</td>
                <td class="px-4 py-2">
                    <x-status-badge :status="$rental->status">{{ App\Models\Rental::statusLabel($rental->status) }}</x-status-badge>
                </td>
                <td class="px-4 py-2 text-right">{{ $rental->total_cost }} руб.</td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-3 text-gray-500">Аренд пока не было.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection