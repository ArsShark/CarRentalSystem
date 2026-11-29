@extends('layouts.app')

@section('title', 'Аренды')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Аренды</h1>
    @can('create', App\Models\Rental::class)
        <a href="{{ route('rentals.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">Оформить аренду</a>
    @endcan
</div>

<form method="GET" action="{{ route('rentals.index') }}" class="mb-6 flex flex-wrap gap-3">
    <x-select name="status" class="w-48">
        <option value="">Все статусы</option>
        @foreach (App\Models\Rental::STATUSES as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ App\Models\Rental::statusLabel($status) }}
            </option>
        @endforeach
    </x-select>
    <x-button>Найти</x-button>
</form>

<table class="w-full bg-white text-left text-sm shadow">
    <thead class="bg-gray-100 text-gray-600">
        <tr>
            <th class="px-4 py-2">Автомобиль</th>
            <th class="px-4 py-2">Клиент</th>
            <th class="px-4 py-2">Даты</th>
            <th class="px-4 py-2">Статус</th>
            <th class="px-4 py-2 text-right">Стоимость</th>
            <th class="px-4 py-2"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rentals as $rental)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                <td class="px-4 py-2">{{ $rental->client->full_name }}</td>
                <td class="px-4 py-2">{{ $rental->start_date->format('d.m.Y') }} — {{ $rental->end_date->format('d.m.Y') }}</td>
                <td class="px-4 py-2"><x-status-badge :status="$rental->status">{{ App\Models\Rental::statusLabel($rental->status) }}</x-status-badge></td>
                <td class="px-4 py-2 text-right">{{ $rental->total_cost }} руб.</td>
                <td class="px-4 py-2 text-right"><a href="{{ route('rentals.show', $rental) }}" class="text-indigo-600 underline">Карточка</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-3 text-gray-500">Аренд не найдено.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-6">{{ $rentals->links() }}</div>
@endsection