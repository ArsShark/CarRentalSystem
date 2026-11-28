@extends('layouts.app')

@section('title', $client->full_name)

@section('content')
@php
    $rentals = $client->rentals;
    $completed = $rentals->where('status', 'completed');
    $totalSpent = $completed->sum('total_cost');
    $activeCount = $rentals->whereIn('status', ['reserved', 'active'])->count();
@endphp

<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">{{ $client->full_name }}</h1>
    <div class="flex gap-3">
        @can('update', $client)
            <a href="{{ route('clients.edit', $client) }}"
               class="rounded border border-indigo-600 px-4 py-2 text-indigo-600">Редактировать</a>
        @endcan
        @can('delete', $client)
            <form method="POST" action="{{ route('clients.destroy', $client) }}"
                  onsubmit="return confirm('Удалить клиента?')">
                @csrf
                @method('DELETE')
                <x-button class="bg-red-600 hover:bg-red-700">Удалить</x-button>
            </form>
        @endcan
    </div>
</div>

<dl class="mt-4 space-y-1 text-gray-700">
    <div><dt class="inline font-medium">Паспорт:</dt> <dd class="inline">{{ $client->passport }}</dd></div>
    <div><dt class="inline font-medium">Телефон:</dt> <dd class="inline">{{ $client->phone }}</dd></div>
    <div><dt class="inline font-medium">В/У:</dt> <dd class="inline">{{ $client->license_number }}</dd></div>
</dl>

<div class="mt-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Всего аренд</p>
        <p class="text-2xl font-bold">{{ $rentals->count() }}</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Активных / в брони</p>
        <p class="text-2xl font-bold">{{ $activeCount }}</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Потрачено (завершённые)</p>
        <p class="text-2xl font-bold">{{ $totalSpent }} руб.</p>
    </div>
</div>

<h2 class="mb-3 mt-10 text-xl font-bold">История аренды</h2>
<table class="w-full bg-white text-left text-sm shadow">
    <thead class="bg-gray-100 text-gray-600">
        <tr>
            <th class="px-4 py-2">Автомобиль</th>
            <th class="px-4 py-2">Даты</th>
            <th class="px-4 py-2">Статус</th>
            <th class="px-4 py-2 text-right">Стоимость</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rentals as $rental)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $rental->car->brand }} {{ $rental->car->model }}</td>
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