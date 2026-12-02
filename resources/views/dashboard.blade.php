@extends('layouts.app')

@section('title', 'Дашборд')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Дашборд</h1>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Выручка (завершённые)</p>
        <p class="text-2xl font-bold text-indigo-600">{{ $totalRevenue }} руб.</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Активных аренд</p>
        <p class="text-2xl font-bold">{{ $byStatus['active']['count'] ?? 0 }}</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Броней</p>
        <p class="text-2xl font-bold">{{ $byStatus['reserved']['count'] ?? 0 }}</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Авто доступно</p>
        <p class="text-2xl font-bold">{{ $fleet['available'] ?? 0 }}</p>
    </div>
</div>

<div class="mt-8 grid gap-8 lg:grid-cols-2">
    <div>
        <h2 class="mb-3 text-xl font-bold">Аренды по статусам</h2>
        <table class="w-full bg-white text-left text-sm shadow">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-2">Статус</th>
                    <th class="px-4 py-2 text-right">Кол-во</th>
                    <th class="px-4 py-2 text-right">Сумма</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($byStatus as $status => $row)
                    <tr class="border-t">
                        <td class="px-4 py-2">
                            <x-status-badge :status="$status">{{ App\Models\Rental::statusLabel($status) }}</x-status-badge>
                        </td>
                        <td class="px-4 py-2 text-right">{{ $row['count'] }}</td>
                        <td class="px-4 py-2 text-right">{{ $row['sum'] }} руб.</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h2 class="mb-3 mt-8 text-xl font-bold">Выручка по месяцам</h2>
        <table class="w-full bg-white text-left text-sm shadow">
            <thead class="bg-gray-100 text-gray-600">
                <tr><th class="px-4 py-2">Месяц</th><th class="px-4 py-2 text-right">Сумма</th></tr>
            </thead>
            <tbody>
                @forelse ($byMonth as $month => $sum)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $month }}</td>
                        <td class="px-4 py-2 text-right">{{ $sum }} руб.</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-3 text-gray-500">Завершённых аренд пока нет.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        <h2 class="mb-3 text-xl font-bold">Топ-5 клиентов по выручке</h2>
        <table class="w-full bg-white text-left text-sm shadow">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-2">Клиент</th>
                    <th class="px-4 py-2 text-right">Аренд</th>
                    <th class="px-4 py-2 text-right">Потрачено</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topClients as $row)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $row['client'] }}</td>
                        <td class="px-4 py-2 text-right">{{ $row['rentals'] }}</td>
                        <td class="px-4 py-2 text-right">{{ $row['spent'] }} руб.</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-3 text-gray-500">Завершённых аренд пока нет.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h2 class="mb-3 mt-8 text-xl font-bold">Парк по статусам</h2>
        <div class="flex flex-wrap gap-2">
            @foreach ($fleet as $status => $count)
                <x-status-badge :status="$status">{{ App\Models\Car::statusLabel($status) }}: {{ $count }}</x-status-badge>
            @endforeach
        </div>
    </div>
</div>
@endsection