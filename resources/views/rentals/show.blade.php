@extends('layouts.app')

@section('title', 'Аренда №' . $rental->id)

@section('content')
@php
    $transitions = [
        'reserved' => ['active' => 'Выдать авто', 'cancelled' => 'Отменить бронь'],
        'active' => ['completed' => 'Завершить аренду', 'cancelled' => 'Отменить аренду'],
    ];
@endphp

<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Аренда №{{ $rental->id }}</h1>
    <x-status-badge :status="$rental->status">{{ App\Models\Rental::statusLabel($rental->status) }}</x-status-badge>
</div>

<dl class="mt-4 space-y-1 text-gray-700">
    <div><dt class="inline font-medium">Автомобиль:</dt> <dd class="inline">{{ $rental->car->brand }} {{ $rental->car->model }}</dd></div>
    <div><dt class="inline font-medium">Клиент:</dt> <dd class="inline">{{ $rental->client->full_name }}</dd></div>
    <div><dt class="inline font-medium">Менеджер:</dt> <dd class="inline">{{ $rental->user?->name ?? '—' }}</dd></div>
    <div><dt class="inline font-medium">Даты:</dt> <dd class="inline">{{ $rental->start_date->format('d.m.Y') }} — {{ $rental->end_date->format('d.m.Y') }}</dd></div>
    <div><dt class="inline font-medium">Стоимость:</dt> <dd class="inline font-bold">{{ $rental->total_cost }} руб.</dd></div>
</dl>

<h2 class="mb-2 mt-6 text-lg font-bold">Услуги</h2>
<ul class="list-inside list-disc text-gray-700">
    @forelse ($rental->services as $service)
        <li>{{ $service->name }} — {{ $service->pivot->price }} руб. (снапшот)</li>
    @empty
        <li class="list-none text-gray-500">Без дополнительных услуг.</li>
    @endforelse
</ul>

<h2 class="mb-2 mt-6 text-lg font-bold">Договор</h2>
<pre class="whitespace-pre-wrap rounded bg-white p-4 text-sm shadow">{{ $rental->contract->terms }}</pre>
<p class="mt-2 text-sm text-gray-500">
   @if ($rental->contract)
    <a href="{{ route('contracts.show', $rental->contract) }}"
       class="mt-2 inline-block text-sm text-indigo-600 underline">Договор целиком</a>
    @include('contracts._signature', ['contract' => $rental->contract])
    @endif
</p>

<div class="mt-6 flex flex-wrap gap-3">
    @if ($rental->status === 'reserved')
        @can('update', $rental)
            <a href="{{ route('rentals.edit', $rental) }}" class="rounded border border-indigo-600 px-4 py-2 text-indigo-600">Редактировать</a>
        @endcan
    @endif

    @foreach ($transitions[$rental->status] ?? [] as $target => $label)
        @can($target === 'cancelled' ? 'cancel' : 'update', $rental)
            <form method="POST" action="{{ route('rentals.status', $rental) }}">
                @csrf
                <input type="hidden" name="status" value="{{ $target }}">
                <x-button class="{{ $target === 'cancelled' ? 'bg-red-600 hover:bg-red-700' : '' }}">{{ $label }}</x-button>
            </form>
        @endcan
    @endforeach

    @can('delete', $rental)
        <form method="POST" action="{{ route('rentals.destroy', $rental) }}" onsubmit="return confirm('Удалить аренду вместе с договором?')">
            @csrf
            @method('DELETE')
            <x-button class="bg-red-600 hover:bg-red-700">Удалить</x-button>
        </form>
    @endcan
</div>
@endsection