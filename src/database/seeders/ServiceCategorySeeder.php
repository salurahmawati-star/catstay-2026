<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        ServiceCategory::updateOrCreate(
            [
                'slug' => 'penitipan',
            ],
            [
                'name' => 'Penitipan',
                'description' => 'Kategori layanan penitipan kucing.',
                'is_active' => true,
            ]
        );
    }
}