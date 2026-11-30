<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    protected $fillable = [
        'name',
        'capacity',
        'area',
        'description',
        'facilities',
        'price_per_hour',
        'image',
        'status',
        'operational_hours',
    ];

    /**
     * Get reservations for this studio.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
