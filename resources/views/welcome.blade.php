@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="py-12 text-center">
    <h1 class="text-4xl font-bold">Система проката автомобилей</h1>
    <p class="mt-4 text-gray-600">Каталог, аренда, договоры — всё в одном месте.</p>

    <div class="mt-8 flex justify-center gap-4">
        @guest
            <a href="{{ route('login') }}" class="rounded bg-indigo-600 px-6 py-3 text-white">Войти</a>
            <a href="{{ route('register') }}" class="rounded border border-indigo-600 px-6 py-3 text-indigo-600">
                Регистрация
            </a>
        @else
            <p class="text-gray-700">
                Вы вошли как {{ auth()->user()->name }}. Разделы каталога и аренд появятся на следующих этапах.
            </p>
        @endguest
    </div>
</div>
@endsection