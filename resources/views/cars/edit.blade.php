@extends('layouts.app')

@section('title', 'Редактирование: ' . $car->brand . ' ' . $car->model)

@section('content')
<h1 class="mb-6 text-2xl font-bold">Редактирование: {{ $car->brand }} {{ $car->model }}</h1>

<form method="POST" action="{{ route('cars.update', $car) }}" enctype="multipart/form-data"
      class="mx-auto max-w-xl space-y-4">
    @method('PUT')
    @include('cars._form', ['car' => $car])
    <x-button>Обновить</x-button>
</form>
@endsection