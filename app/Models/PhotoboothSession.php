<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoboothSession extends Model
{
    protected $table = 'photobooth_sessions';
    protected $fillable = [
        'session_code',
        'frame_name',
        'total_shots',
        'price',
        'payment_method',
        'full_frame_path',
        'gif_path',
        'single_photos_json',
    ];

    protected $casts = [
        'single_photos_json' => 'array',
    ];
}