<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyMenu extends Model
{
    use HasFactory;

    protected $fillable = ['day', 'meal_id', 'meal_time', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}
