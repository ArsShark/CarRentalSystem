@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="mx-auto max-w-md">
    <h1 class="mb-6 text-2xl font-bold">Вход</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-label for="email">Email</x-label>
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus />
            <x-error name="email" />
        </div>

        <div>
            <x-label for="password">Пароль</x-label>
            <x-input id="password" name="password" type="password" required />
            <x-error name="password" />
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-gray-300">
            Запомнить меня
        </label>

        <x-button>Войти</x-button>
    </form>

    <p class="mt-4 text-sm">
        Нет аккаунта?
        <a href="{{ route('register') }}" class="text-indigo-600 underline">Зарегистрироваться</a>
    </p>
</div>
@endsection