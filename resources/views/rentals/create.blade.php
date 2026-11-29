@extends('layouts.app')

@section('title', 'Новая аренда')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Новая аренда</h1>

<form method="POST" action="{{ route('rentals.store') }}" class="mx-auto max-w-xl space-y-4">
    @include('rentals._form', ['rental' => null])
    <x-button>Оформить</x-button>
</form>
@endsection