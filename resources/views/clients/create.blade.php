@extends('layouts.app')

@section('title', 'Новый клиент')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Новый клиент</h1>

<form method="POST" action="{{ route('clients.store') }}" class="mx-auto max-w-xl space-y-4">
    @include('clients._form', ['client' => null])
    <x-button>Сохранить</x-button>
</form>
@endsection