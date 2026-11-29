@extends('layouts.app')

@section('title', 'Редактирование аренды №' . $rental->id)

@section('content')
<h1 class="mb-6 text-2xl font-bold">Редактирование аренды №{{ $rental->id }}</h1>

<form method="POST" action="{{ route('rentals.update', $rental) }}" class="mx-auto max-w-xl space-y-4">
    @method('PUT')
    @include('rentals._form', ['rental' => $rental])
    <x-button>Обновить</x-button>
</form>
@endsection