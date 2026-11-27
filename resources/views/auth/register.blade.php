@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="mx-auto max-w-md">
    <h1 class="mb-6 text-2xl font-bold">Регистрация</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-label for="name">Имя</x-label>
            <x-input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus />
            <x-error name="name" />
        </div>

        <div>
            <x-label for="email">Email</x-label>
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required />
            <x-error name="email" />
        </div>

        <div>
            <x-label for="password">Пароль</x-label>
            <x-input id="password" name="password" type="password" required />
            <x-error name="password" />
        </div>

        <div>
            <x-label for="password_confirmation">Повторите пароль</x-label>
            <x-input id="password_confirmation" name="password_confirmation" type="password" required />
        </div>

        <x-button>Зарегистрироваться</x-button>
    </form>

    <p class="mt-4 text-sm">
        Уже есть аккаунт?
        <a href="{{ route('login') }}" class="text-indigo-600 underline">Войти</a>
    </p>
</div>
@endsection