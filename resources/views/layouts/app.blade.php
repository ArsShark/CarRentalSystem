<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Главная') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <nav class="bg-white shadow" x-data="{ open: false }">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">
                    {{ config('app.name') }}
                </a>
                <a href="{{ route('cars.index') }}" class="text-sm hover:underline">Каталог</a>
                <a href="{{ route('clients.index') }}" class="text-sm hover:underline">Клиенты</a>
                <a href="{{ route('rentals.index') }}" class="text-sm hover:underline">Аренды</a>
                @can('viewAny', App\Models\Rental::class)
                <a href="{{ route('dashboard') }}" class="text-sm hover:underline">Дашборд</a>
                @endcan
                @can('viewAny', App\Models\Service::class)
                <a href="{{ route('services.index') }}" class="text-sm hover:underline">Услуги</a>
                @endcan
                <div class="hidden items-center gap-4 sm:flex">
                    @auth
                        <span class="text-sm text-gray-500">
                            {{ auth()->user()->name }} ({{ auth()->user()->role }})
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:underline">Выйти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm hover:underline">Войти</a>
                        <a href="{{ route('register') }}" class="rounded bg-indigo-600 px-3 py-1.5 text-sm text-white">
                            Регистрация
                        </a>
                    @endauth
                </div>

                <button class="sm:hidden" @click="open = !open" aria-label="Меню">☰</button>
            </div>

            <div class="space-y-2 pb-3 sm:hidden" x-show="open" x-cloak>
                @auth
                    <p class="text-sm text-gray-500">{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-sm">Войти</a>
                    <a href="{{ route('register') }}" class="block text-sm">Регистрация</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8">
        @if (session('success'))
            <div class="mb-4 rounded border border-green-300 bg-green-100 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded border border-red-300 bg-red-100 px-4 py-3 text-red-800">
                {{ session('error') }}
             </div>
        @endif

        @yield('content')
    </main>
</body>
</html>