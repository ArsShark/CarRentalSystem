@extends('layouts.app')

@section('title', 'Редактирование: ' . $service->name)

@section('content')
<h1 class="mb-6 text-2xl font-bold">Редактирование: {{ $service->name }}</h1>

<form method="POST" action="{{ route('services.update', $service) }}" class="mx-auto max-w-xl space-y-4">
    @method('PUT')
    @include('services._form', ['service' => $service])
    <x-button>Обновить</x-button>
</form>
@endsection