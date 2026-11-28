@extends('layouts.app')

@section('title', 'Новый автомобиль')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Новый автомобиль</h1>

<form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data"
      class="mx-auto max-w-xl space-y-4">
    @include('cars._form', ['car' => null])
    <x-button>Сохранить</x-button>
</form>
@endsection