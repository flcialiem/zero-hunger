<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClaimSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@test.com')->first();

        $foodItem = FoodItem::where('title', 'Ayam Geprek Sambal Matah')->first();

        if ($foodItem) {
            Claim::create([
                'food_item_id' => $foodItem->id,
                'user_id' => $user->id,
                'pickup_code' => strtoupper(Str::random(6)),
                'status' => 'pending',
                'claimed_at' => now(),
            ]);

            $foodItem->update(['is_available' => false]);
        }

        $foodItem2 = FoodItem::where('title', 'Soto Ayam')->first();

        if ($foodItem2) {
            Claim::create([
                'food_item_id' => $foodItem2->id,
                'user_id' => $user->id,
                'pickup_code' => strtoupper(Str::random(6)),
                'status' => 'completed',
                'claimed_at' => now()->subHours(2),
            ]);

            $foodItem2->update(['is_available' => false]);
        }
    }
}
