@extends('layouts.app')

@section('title', 'Редактирование: ' . $client->full_name)

@section('content')
<h1 class="mb-6 text-2xl font-bold">Редактирование: {{ $client->full_name }}</h1>

<form method="POST" action="{{ route('clients.update', $client) }}" class="mx-auto max-w-xl space-y-4">
    @method('PUT')
    @include('clients._form', ['client' => $client])
    <x-button>Обновить</x-button>
</form>
@endsection