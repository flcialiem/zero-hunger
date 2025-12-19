<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'image_path',
        'pickup_deadline',
        'latitude',
        'longitude',
        'address',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'pickup_deadline' => 'datetime',
            'is_available' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function claim()
    {
        return $this->hasOne(Claim::class);
    }
}
