<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'report_date',
        'session',
        'photo',
        'food_status',
        'water_status',
        'toilet_status',
        'condition',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'food_status' => 'boolean',
            'water_status' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}