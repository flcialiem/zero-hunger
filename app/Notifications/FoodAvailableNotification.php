<?php

namespace App\Notifications;

use App\Models\FoodItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FoodAvailableNotification extends Notification
{
    use Queueable;

    public function __construct(public FoodItem $foodItem) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'food_item_id' => $this->foodItem->id,
            'title' => $this->foodItem->title,
            'restaurant_name' => $this->foodItem->user->name,
            'address' => $this->foodItem->address,
            'message' => "Makanan {$this->foodItem->title} tersedia di dekat Anda!",
        ];
    }
}
