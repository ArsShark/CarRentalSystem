<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceFactory> */
    use HasFactory;

    protected $fillable = ['name', 'price'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function rentals(): BelongsToMany
    {
        return $this->belongsToMany(Rental::class, 'rental_service')->withPivot('price');
    }
}