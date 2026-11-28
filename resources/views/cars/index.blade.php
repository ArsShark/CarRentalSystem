@extends('layouts.app')

@section('title', 'Каталог автомобилей')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Каталог автомобилей</h1>
    @can('create', App\Models\Car::class)
        <a href="{{ route('cars.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">Добавить авто</a>
    @endcan
</div>

<form method="GET" action="{{ route('cars.index') }}" class="mb-6 flex flex-wrap gap-3">
    <x-input name="q" value="{{ request('q') }}" placeholder="Марка или модель" class="w-64" />
    <x-select name="status" class="w-48">
        <option value="">Все статусы</option>
        @foreach (App\Models\Car::STATUSES as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ App\Models\Car::statusLabel($status) }}
            </option>
        @endforeach
    </x-select>
    <x-button>Найти</x-button>
</form>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($cars as $car)
        <div class="rounded-lg bg-white p-4 shadow">
            @if ($car->image)
                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}"
                     class="mb-3 h-40 w-full rounded object-cover">
            @else
                <div class="mb-3 flex h-40 w-full items-center justify-center rounded bg-gray-100 text-gray-400">Нет фото</div>
            @endif

            <div class="flex items-start justify-between gap-2">
                <h2 class="font-semibold">{{ $car->brand }} {{ $car->model }}</h2>
                <x-status-badge :status="$car->status">{{ App\Models\Car::statusLabel($car->status) }}</x-status-badge>
            </div>
            <p class="text-sm text-gray-500">{{ $car->year }} · {{ $car->color }}</p>
            <p class="mt-2 font-bold text-indigo-600">{{ $car->price_per_day }} руб./день</p>
            <a href="{{ route('cars.show', $car) }}" class="mt-3 inline-block text-sm text-indigo-600 underline">Подробнее</a>
        </div>
    @empty
        <p class="text-gray-500">Ничего не найдено.</p>
    @endforelse
</div>

<div class="mt-6">{{ $cars->links() }}</div>
@endsection