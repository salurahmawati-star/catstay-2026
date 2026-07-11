<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'logo',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'phone',
        'email',
        'address',
        'operational_hours',
    ];
}