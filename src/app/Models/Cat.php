<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'breed',
        'age',
        'age_type',
        'gender',
        'weight',
        'health_condition',
        'special_note',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
        ];
    }

    /**
     * Relationship
     */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Accessor
     */

    protected function ageLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => "{$this->age} " . ($this->age_type === 'year' ? 'Tahun' : 'Bulan'),
        );
    }

    protected function genderLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->gender === 'male' ? 'Jantan' : 'Betina',
        );
    }
}