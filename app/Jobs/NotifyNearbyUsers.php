<?php

namespace App\Jobs;

use App\Models\FoodItem;
use App\Models\User;
use App\Notifications\FoodAvailableNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class NotifyNearbyUsers implements ShouldQueue
{
    use Queueable;

    public function __construct(public FoodItem $foodItem) {}

    public function handle(): void
    {
        $nearbyUsers = User::where('role', 'user')
            ->whereNotNull('default_lat')
            ->whereNotNull('default_long')
            ->get()
            ->filter(function ($user) {
                $distance = $this->calculateDistance(
                    $this->foodItem->latitude,
                    $this->foodItem->longitude,
                    $user->default_lat,
                    $user->default_long
                );
                return $distance <= 10;
            });

        foreach ($nearbyUsers as $user) {
            $user->notify(new FoodAvailableNotification($this->foodItem));
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
