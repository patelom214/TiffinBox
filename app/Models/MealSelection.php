<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealSelection extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id', 'meal_id', 'date', 'meal_time', 'status', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}
