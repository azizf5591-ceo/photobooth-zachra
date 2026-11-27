<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalSetting extends Model
{
    protected $fillable = [
        'rental_name',
        'qris_image_path',
    ];
}