<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    /** @use HasFactory<\Database\Factories\CarFactory> */
    use HasFactory;

    public const STATUSES = ['available', 'rented', 'maintenance'];

    protected $fillable = [
        'brand', 'model', 'year', 'color', 'price_per_day', 'status', 'image',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'price_per_day' => 'decimal:2',
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public static function statusLabel(string $status): string
    {
    return match ($status) {
        'available' => 'Доступен',
        'rented' => 'В аренде',
        'maintenance' => 'На обслуживании',
        default => $status,
        };
    }
}