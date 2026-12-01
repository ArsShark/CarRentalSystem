@extends('layouts.app')

@section('title', 'Договор №' . $contract->id)

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Договор №{{ $contract->id }}</h1>
    @can('update', $contract)
        <a href="{{ route('contracts.edit', $contract) }}"
           class="rounded border border-indigo-600 px-4 py-2 text-indigo-600">Редактировать</a>
    @endcan
</div>

<dl class="grid gap-4 rounded-lg bg-white p-6 shadow sm:grid-cols-2">
    <div>
        <dt class="text-sm text-gray-500">Аренда</dt>
        <dd class="font-medium">
            <a href="{{ route('rentals.show', $contract->rental) }}" class="text-indigo-600 underline">
                №{{ $contract->rental_id }}
            </a>
        </dd>
    </div>
    <div>
        <dt class="text-sm text-gray-500">Автомобиль</dt>
        <dd class="font-medium">{{ $contract->rental->car->brand }} {{ $contract->rental->car->model }}</dd>
    </div>
    <div>
        <dt class="text-sm text-gray-500">Клиент</dt>
        <dd class="font-medium">{{ $contract->rental->client->full_name }}</dd>
    </div>
    <div>
        <dt class="text-sm text-gray-500">Подписан</dt>
        <dd class="font-medium">{{ $contract->signed_at?->format('d.m.Y H:i') ?? 'не подписан' }}</dd>
    </div>
</dl>

<h2 class="mb-2 mt-8 text-xl font-bold">Условия</h2>
<pre class="whitespace-pre-wrap rounded-lg bg-white p-6 font-sans shadow">{{ $contract->terms }}</pre>

@include('contracts._signature', ['contract' => $contract])
@endsection