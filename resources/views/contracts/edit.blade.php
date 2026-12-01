@extends('layouts.app')

@section('title', 'Договор №' . $contract->id . ' — редактирование')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Договор №{{ $contract->id }} — редактирование</h1>

<form method="POST" action="{{ route('contracts.update', $contract) }}" enctype="multipart/form-data"
      class="mx-auto max-w-2xl space-y-4">
    @csrf
    @method('PUT')

    <div>
        <x-label for="terms">Условия договора</x-label>
        <x-textarea id="terms" name="terms">{{ old('terms', $contract->terms) }}</x-textarea>
        <x-error name="terms" />
    </div>

    <div>
        <x-label for="signature">Скан подписи</x-label>
        @if ($contract->signature_path)
            <p class="mb-1 text-sm text-gray-500">Текущий скан будет заменён новым файлом.</p>
        @endif
        <input type="file" id="signature" name="signature" accept=".jpg,.jpeg,.png,.pdf" class="block text-sm">
        <x-error name="signature" />
        <p class="mt-1 text-xs text-gray-500">JPG/PNG/PDF до 4 МБ. После ошибки валидации файл нужно выбрать заново.</p>
    </div>

    <x-button>Сохранить договор</x-button>
</form>
@endsection