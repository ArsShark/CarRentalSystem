@extends('layouts.app')

@section('title', 'Услуги')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Услуги</h1>
    @can('create', App\Models\Service::class)
        <a href="{{ route('services.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">Добавить услугу</a>
    @endcan
</div>

<form method="GET" action="{{ route('services.index') }}" class="mb-6 flex flex-wrap gap-3">
    <x-input name="q" value="{{ request('q') }}" placeholder="Название услуги" class="w-80" />
    <x-button>Найти</x-button>
</form>

<table class="w-full bg-white text-left text-sm shadow">
    <thead class="bg-gray-100 text-gray-600">
        <tr>
            <th class="px-4 py-2">Название</th>
            <th class="px-4 py-2 text-right">Цена</th>
            <th class="px-4 py-2"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($services as $service)
            <tr class="border-t">
                <td class="px-4 py-2 font-medium">{{ $service->name }}</td>
                <td class="px-4 py-2 text-right">{{ $service->price }} руб.</td>
                <td class="px-4 py-2 text-right">
                    @can('update', $service)
                        <a href="{{ route('services.edit', $service) }}" class="text-indigo-600 underline">Изменить</a>
                    @endcan
                    @can('delete', $service)
                        <form method="POST" action="{{ route('services.destroy', $service) }}" class="inline"
                              onsubmit="return confirm('Удалить услугу?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 underline">Удалить</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="px-4 py-3 text-gray-500">Ничего не найдено.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-6">{{ $services->links() }}</div>
@endsection