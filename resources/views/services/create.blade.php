@extends('layouts.app')

@section('title', 'Новая услуга')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Новая услуга</h1>

<form method="POST" action="{{ route('services.store') }}" class="mx-auto max-w-xl space-y-4">
    @include('services._form', ['service' => null])
    <x-button>Сохранить</x-button>
</form>
@endsection