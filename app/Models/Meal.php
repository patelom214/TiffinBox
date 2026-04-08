<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'category', 'type', 'image', 'calories', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function weeklyMenus()
    {
        return $this->hasMany(WeeklyMenu::class);
    }

    public function mealSelections()
    {
        return $this->hasMany(MealSelection::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
