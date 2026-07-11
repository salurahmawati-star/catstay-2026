<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_capacity',
        'booking_deadline',
        'close_saturday',
        'close_sunday',
        'close_public_holiday',
        'minimum_day',
        'maximum_day',
        'additional_fee',
        'booking_note',
    ];

    protected function casts(): array
    {
        return [
            'booking_deadline' => 'datetime:H:i',
            'close_saturday' => 'boolean',
            'close_sunday' => 'boolean',
            'close_public_holiday' => 'boolean',
            'additional_fee' => 'decimal:2',
        ];
    }
}