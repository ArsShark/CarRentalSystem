<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    /** @use HasFactory<\Database\Factories\RentalFactory> */
    use HasFactory;

    public const STATUSES = ['reserved', 'active', 'completed', 'cancelled'];

    protected $fillable = [
        'car_id', 'client_id', 'user_id',
        'start_date', 'end_date', 'total_cost', 'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_cost' => 'decimal:2',
        ];
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'rental_service')->withPivot('price');
    }

    public static function statusLabel(string $status): string
    {
    return match ($status) {
        'reserved' => 'Бронь',
        'active' => 'Активна',
        'completed' => 'Завершена',
        'cancelled' => 'Отменена',
        default => $status,
        };
    }
}