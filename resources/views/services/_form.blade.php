@csrf

<div>
    <x-label for="name">Название</x-label>
    <x-input id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required />
    <x-error name="name" />
</div>

<div>
    <x-label for="price">Цена, руб.</x-label>
    <x-input id="price" name="price" type="number" step="0.01" value="{{ old('price', $service->price ?? '') }}" required />
    <x-error name="price" />
</div>