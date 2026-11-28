@extends('layouts.app')

@section('title', 'Клиенты')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Клиенты</h1>
    @can('create', App\Models\Client::class)
        <a href="{{ route('clients.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">Добавить клиента</a>
    @endcan
</div>

<form method="GET" action="{{ route('clients.index') }}" class="mb-6 flex flex-wrap gap-3">
    <x-input name="q" value="{{ request('q') }}" placeholder="ФИО, паспорт или телефон" class="w-72" />
    <x-button>Найти</x-button>
</form>

<table class="w-full bg-white text-left text-sm shadow">
    <thead class="bg-gray-100 text-gray-600">
        <tr>
            <th class="px-4 py-2">ФИО</th>
            <th class="px-4 py-2">Паспорт</th>
            <th class="px-4 py-2">Телефон</th>
            <th class="px-4 py-2">В/У</th>
            <th class="px-4 py-2 text-right">Аренд</th>
            <th class="px-4 py-2"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($clients as $client)
            <tr class="border-t">
                <td class="px-4 py-2 font-medium">{{ $client->full_name }}</td>
                <td class="px-4 py-2">{{ $client->passport }}</td>
                <td class="px-4 py-2">{{ $client->phone }}</td>
                <td class="px-4 py-2">{{ $client->license_number }}</td>
                <td class="px-4 py-2 text-right">{{ $client->rentals_count }}</td>
                <td class="px-4 py-2 text-right">
                    <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 underline">Карточка</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-3 text-gray-500">Ничего не найдено.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-6">{{ $clients->links() }}</div>
@endsection