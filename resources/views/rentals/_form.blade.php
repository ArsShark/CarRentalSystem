@csrf

<div>
    <x-label for="car_id">Автомобиль</x-label>
    <x-select id="car_id" name="car_id">
        @foreach ($cars as $car)
            <option value="{{ $car->id }}" @selected(old('car_id', $rental->car_id ?? '') == $car->id)>
                {{ $car->brand }} {{ $car->model }} — {{ $car->price_per_day }} руб./день
            </option>
        @endforeach
    </x-select>
    <x-error name="car_id" />
</div>

<div>
    <x-label for="client_id">Клиент</x-label>
    <x-select id="client_id" name="client_id">
        @foreach ($clients as $client)
            <option value="{{ $client->id }}" @selected(old('client_id', $rental->client_id ?? '') == $client->id)>
                {{ $client->full_name }} ({{ $client->passport }})
            </option>
        @endforeach
    </x-select>
    <x-error name="client_id" />
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-label for="start_date">Дата начала</x-label>
        <x-input id="start_date" name="start_date" type="date"
                 value="{{ old('start_date', $rental?->start_date?->format('Y-m-d') ?? '') }}" required />
        <x-error name="start_date" />
    </div>
    <div>
        <x-label for="end_date">Дата окончания</x-label>
        <x-input id="end_date" name="end_date" type="date"
                 value="{{ old('end_date', $rental?->end_date?->format('Y-m-d') ?? '') }}" required />
        <x-error name="end_date" />
    </div>
</div>

    <div x-data="availabilityChecker()" class="rounded-lg border border-gray-200 p-4">
    <x-button type="button" @click="check()">Проверить доступность</x-button>

    <template x-if="message">
        <p class="mt-2 text-sm font-medium" :class="available ? 'text-green-700' : 'text-red-700'" x-text="message"></p>
    </template>

    <template x-for="conflict in conflicts" :key="conflict.id">
        <p class="mt-1 text-sm text-red-600"
           x-text="`Пересечение с арендой №${conflict.id}: ${conflict.dates} (${conflict.status})`"></p>
    </template>
    </div>

    <script>
        function availabilityChecker() {
            return {
                available: null,
                message: '',
                conflicts: [],
                async check() {
                    const params = new URLSearchParams({
                        car_id: document.querySelector('[name="car_id"]').value,
                        start_date: document.querySelector('[name="start_date"]').value,
                        end_date: document.querySelector('[name="end_date"]').value,
                    });

                    const { data } = await window.axios.get(`{{ route('availability') }}?${params}`);

                    this.available = data.available;
                    this.conflicts = data.conflicts;
                    this.message = data.available
                        ? 'Автомобиль свободен в выбранные даты.'
                        : 'Автомобиль занят в эти даты:';
                },
            };
        }
    </script>
<div>
    <x-label>Дополнительные услуги</x-label>
    <div class="mt-1 space-y-1">
        @foreach ($services as $service)
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="services[]" value="{{ $service->id }}"
                       @checked(in_array($service->id, old('services', $rental?->services->pluck('id')->all() ?? [])))>
                {{ $service->name }} — {{ $service->price }} руб.
            </label>
        @endforeach
    </div>
    <x-error name="services" />
    <p class="mt-1 text-xs text-gray-500">Стоимость рассчитается при оформлении: дни × цена авто + услуги.</p>
</div>