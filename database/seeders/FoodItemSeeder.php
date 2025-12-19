<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class FoodItemSeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = User::where('email', 'restaurant@test.com')->first();

        $foodItems = [
            [
                'title' => 'Nasi Goreng Spesial',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar. Dibuat pagi ini dan masih dalam kondisi baik.',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Mie Ayam Bakso',
                'description' => 'Mie ayam dengan bakso sapi, pangsit goreng, dan kuah kaldu segar.',
                'latitude' => -6.2050,
                'longitude' => 106.8420,
                'address' => 'Jl. Thamrin No. 45, Jakarta Pusat',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Soto Ayam',
                'description' => 'Soto ayam kuning dengan suwiran ayam kampung, telur rebus, dan emping.',
                'latitude' => -6.2100,
                'longitude' => 106.8490,
                'address' => 'Jl. MH Thamrin No. 78, Jakarta Pusat',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Gado-Gado',
                'description' => 'Sayuran rebus dengan bumbu kacang, tahu, tempe, dan lontong. Masih fresh!',
                'latitude' => -6.2020,
                'longitude' => 106.8380,
                'address' => 'Jl. Gatot Subroto No. 90, Jakarta Selatan',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Nasi Uduk Komplit',
                'description' => 'Nasi uduk dengan ayam goreng, telur balado, tempe orek, dan kerupuk.',
                'latitude' => -6.2150,
                'longitude' => 106.8520,
                'address' => 'Jl. Rasuna Said No. 12, Jakarta Selatan',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Rendang Sapi',
                'description' => 'Rendang daging sapi empuk dengan bumbu rempah tradisional, porsi 5 pack.',
                'latitude' => -6.2000,
                'longitude' => 106.8400,
                'address' => 'Jl. Kuningan No. 34, Jakarta Selatan',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Ayam Geprek Sambal Matah',
                'description' => 'Ayam goreng crispy dengan sambal matah pedas dan nasi putih hangat.',
                'latitude' => -6.2180,
                'longitude' => 106.8550,
                'address' => 'Jl. HR Rasuna Said No. 56, Jakarta Selatan',
                'pickup_deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Bakso Urat Jumbo',
                'description' => 'Bakso urat jumbo dengan mie, tahu, dan kuah kaldu sapi segar.',
                'latitude' => -6.1950,
                'longitude' => 106.8350,
                'address' => 'Jl. Senopati No. 67, Jakarta Selatan',
                'pickup_deadline' => now()->addDays(1),
            ],
        ];

        foreach ($foodItems as $item) {
            FoodItem::create([
                'user_id' => $restaurant->id,
                'title' => $item['title'],
                'description' => $item['description'],
                'latitude' => $item['latitude'],
                'longitude' => $item['longitude'],
                'address' => $item['address'],
                'pickup_deadline' => $item['pickup_deadline'],
                'is_available' => true,
            ]);
        }
    }
}
