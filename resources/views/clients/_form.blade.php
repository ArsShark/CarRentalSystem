@csrf

<div>
    <x-label for="full_name">ФИО</x-label>
    <x-input id="full_name" name="full_name" value="{{ old('full_name', $client->full_name ?? '') }}" required />
    <x-error name="full_name" />
</div>

<div>
    <x-label for="passport">Паспорт</x-label>
    <x-input id="passport" name="passport" value="{{ old('passport', $client->passport ?? '') }}" required />
    <x-error name="passport" />
</div>

<div>
    <x-label for="phone">Телефон</x-label>
    <x-input id="phone" name="phone" value="{{ old('phone', $client->phone ?? '') }}" required />
    <x-error name="phone" />
</div>

<div>
    <x-label for="license_number">Водительское удостоверение</x-label>
    <x-input id="license_number" name="license_number" value="{{ old('license_number', $client->license_number ?? '') }}" required />
    <x-error name="license_number" />
</div>