@props(['status'])

@php
    $classes = match ($status) {
        'available', 'completed' => 'bg-green-100 text-green-800',
        'rented', 'active' => 'bg-blue-100 text-blue-800',
        'reserved' => 'bg-yellow-100 text-yellow-800',
        'maintenance', 'cancelled' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>