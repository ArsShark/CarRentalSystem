@csrf

<div>
    <x-label for="brand">Марка</x-label>
    <x-input id="brand" name="brand" value="{{ old('brand', $car->brand ?? '') }}" required />
    <x-error name="brand" />
</div>

<div>
    <x-label for="model">Модель</x-label>
    <x-input id="model" name="model" value="{{ old('model', $car->model ?? '') }}" required />
    <x-error name="model" />
</div>

<div>
    <x-label for="year">Год</x-label>
    <x-input id="year" name="year" type="number" value="{{ old('year', $car->year ?? '') }}" required />
    <x-error name="year" />
</div>

<div>
    <x-label for="color">Цвет</x-label>
    <x-input id="color" name="color" value="{{ old('color', $car->color ?? '') }}" required />
    <x-error name="color" />
</div>

<div>
    <x-label for="price_per_day">Цена за день, руб.</x-label>
    <x-input id="price_per_day" name="price_per_day" type="number" step="0.01"
             value="{{ old('price_per_day', $car->price_per_day ?? '') }}" required />
    <x-error name="price_per_day" />
</div>

<div>
    <x-label for="status">Статус</x-label>
    <x-select id="status" name="status">
        @foreach (App\Models\Car::STATUSES as $status)
            <option value="{{ $status }}" @selected(old('status', $car->status ?? 'available') === $status)>
                {{ App\Models\Car::statusLabel($status) }}
            </option>
        @endforeach
    </x-select>
    <x-error name="status" />
</div>

<div>
    <x-label for="image">Фото</x-label>
    @if ($car?->image)
        <img src="{{ asset('storage/' . $car->image) }}" alt="Текущее фото" class="mb-2 h-32 rounded object-cover">
    @endif
    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="block text-sm">
    <x-error name="image" />
    <p class="mt-1 text-xs text-gray-500">JPG/PNG/WebP до 2 МБ. После ошибки валидации файл нужно выбрать заново.</p>
</div>