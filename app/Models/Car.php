<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'name',
        'plate_number',
        'category',
        'transmission',
        'price_per_day',
        'status',
        'image_path',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);  
    }
}