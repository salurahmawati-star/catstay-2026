<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $category = ServiceCategory::where('slug', 'penitipan')->first();

        $rooms = [

            [
                'name' => 'Standard Room',
                'price' => 50000,
                'capacity' => 20,
                'description' => 'Kamar standar yang nyaman untuk penitipan harian.',
                'facilities' => 'Makan 2x sehari, minum, kandang bersih.',
            ],

            [
                'name' => 'Deluxe Room',
                'price' => 75000,
                'capacity' => 15,
                'description' => 'Kamar lebih luas dengan area bermain.',
                'facilities' => 'Area bermain, makan premium, pembersihan rutin.',
            ],

            [
                'name' => 'VIP Room',
                'price' => 100000,
                'capacity' => 10,
                'description' => 'Kamar VIP dengan kenyamanan maksimal.',
                'facilities' => 'AC, CCTV, area bermain pribadi, makan premium.',
            ],

            [
                'name' => 'Royal Suite',
                'price' => 150000,
                'capacity' => 5,
                'description' => 'Kamar eksklusif dengan fasilitas terbaik.',
                'facilities' => 'Private room, AC, CCTV, grooming ringan, makanan premium.',
            ],

        ];

        foreach ($rooms as $room) {

            Service::updateOrCreate(
                [
                    'slug' => Str::slug($room['name']),
                ],
                [
                    'service_category_id' => $category->id,
                    'name' => $room['name'],
                    'price_per_day' => $room['price'],
                    'max_capacity' => $room['capacity'],
                    'description' => $room['description'],
                    'facilities' => $room['facilities'],
                    'is_active' => true,
                ]
            );
        }
    }
}