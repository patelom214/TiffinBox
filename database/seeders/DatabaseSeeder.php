<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Plan;
use App\Models\Meal;
use App\Models\WeeklyMenu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──────────────────────────────────────
        User::create([
            'name'           => 'Admin',
            'email'          => 'admin@tiffin.com',
            'password'       => Hash::make('password'),
            'role'           => 'admin',
            'phone'          => '9999999999',
            'wallet_balance' => 0,
            'is_active'      => true,
        ]);

        // ── Demo User ────────────────────────────────────────
        User::create([
            'name'           => 'Rahul Sharma',
            'email'          => 'user@tiffin.com',
            'password'       => Hash::make('password'),
            'role'           => 'user',
            'phone'          => '9876543210',
            'address'        => '12, Shivaji Nagar, Pune - 411005',
            'wallet_balance' => 500.00,
            'is_active'      => true,
        ]);

        // ── Plans ────────────────────────────────────────────
        Plan::create([
            'name'          => 'Basic Weekly',
            'description'   => 'Perfect for students and single professionals. Get one fresh meal delivered daily.',
            'type'          => 'weekly',
            'price'         => 699.00,
            'duration_days' => 7,
            'meals_per_day' => 1,
            'features'      => json_encode(['Veg meals only', 'Skip any meal', 'Doorstep delivery']),
            'is_active'     => true,
            'is_popular'    => false,
        ]);

        Plan::create([
            'name'          => 'Standard Weekly',
            'description'   => 'Our most popular plan! Lunch + Dinner delivered fresh every day. 100% pure vegetarian meals.',
            'type'          => 'weekly',
            'price'         => 999.00,
            'duration_days' => 7,
            'meals_per_day' => 2,
            'features'      => json_encode(['100% Pure Veg', 'Skip & Pause anytime', 'Priority delivery', 'Wallet payments']),
            'is_active'     => true,
            'is_popular'    => true,
        ]);

        Plan::create([
            'name'          => 'Premium Monthly',
            'description'   => 'Full 3 pure-veg meals per day for an entire month. Best value for families and working professionals.',
            'type'          => 'monthly',
            'price'         => 2999.00,
            'duration_days' => 30,
            'meals_per_day' => 3,
            'features'      => json_encode(['100% Pure Veg', '3 meals per day', 'Auto-renew option', 'Free delivery', 'Meal customization', '24/7 Support']),
            'is_active'     => true,
            'is_popular'    => false,
        ]);

        // ── Meals ────────────────────────────────────────────
        $meals = [
            ['name'=>'Poha & Chai',           'description'=>'Light flattened rice with spices and ginger tea.',               'price'=>60,  'category'=>'breakfast', 'type'=>'veg', 'calories'=>320],
            ['name'=>'Aloo Paratha',           'description'=>'Whole wheat paratha stuffed with spiced potatoes with curd.',    'price'=>80,  'category'=>'breakfast', 'type'=>'veg', 'calories'=>450],
            ['name'=>'Upma',                   'description'=>'South Indian semolina dish with vegetables and curry leaves.',   'price'=>60,  'category'=>'breakfast', 'type'=>'veg', 'calories'=>340],
            ['name'=>'Dal Rice',               'description'=>'Comfort yellow dal with steamed basmati rice and pickle.',      'price'=>120, 'category'=>'lunch',     'type'=>'veg', 'calories'=>520],
            ['name'=>'Paneer Butter Masala',   'description'=>'Rich, creamy paneer curry with fragrant spices and naan.',      'price'=>150, 'category'=>'lunch',     'type'=>'veg', 'calories'=>600],
            ['name'=>'Rajma Chawal',           'description'=>'North Indian kidney bean curry with fluffy rice.',              'price'=>130, 'category'=>'lunch',     'type'=>'veg', 'calories'=>550],
            ['name'=>'Chole Bhature',          'description'=>'Spicy chickpea curry with fluffy deep-fried bread.',           'price'=>140, 'category'=>'lunch',     'type'=>'veg', 'calories'=>620],
            ['name'=>'Roti Sabzi',             'description'=>'Fresh soft rotis with seasonal mixed vegetable curry.',        'price'=>100, 'category'=>'dinner',    'type'=>'veg', 'calories'=>400],
            ['name'=>'Khichdi & Kadhi',        'description'=>'Warm one-pot rice & lentil khichdi with tangy kadhi.',         'price'=>90,  'category'=>'dinner',    'type'=>'veg', 'calories'=>380],
            ['name'=>'Veg Biryani',            'description'=>'Fragrant basmati rice with mixed vegetables and spices.',      'price'=>140, 'category'=>'dinner',    'type'=>'veg', 'calories'=>580],
            ['name'=>'Palak Paneer Roti',      'description'=>'Cottage cheese in spinach gravy served with hot rotis.',       'price'=>130, 'category'=>'dinner',    'type'=>'veg', 'calories'=>480],
            ['name'=>'Samosa (2 pcs)',          'description'=>'Crispy pastry stuffed with spiced potatoes & peas.',           'price'=>40,  'category'=>'snack',     'type'=>'veg', 'calories'=>240],
        ];

        foreach ($meals as $mealData) {
            Meal::create(array_merge($mealData, ['is_active' => true]));
        }

        // ── Weekly Menu ──────────────────────────────────────
        $schedule = [
            'Monday'    => ['breakfast'=>1, 'lunch'=>4, 'dinner'=>8],
            'Tuesday'   => ['breakfast'=>2, 'lunch'=>5, 'dinner'=>9],
            'Wednesday' => ['breakfast'=>1, 'lunch'=>6, 'dinner'=>10],
            'Thursday'  => ['breakfast'=>3, 'lunch'=>7, 'dinner'=>8],
            'Friday'    => ['breakfast'=>2, 'lunch'=>4, 'dinner'=>11],
            'Saturday'  => ['breakfast'=>1, 'lunch'=>6, 'dinner'=>9],
            'Sunday'    => ['breakfast'=>2, 'lunch'=>5, 'dinner'=>10],
        ];

        foreach ($schedule as $day => $slots) {
            foreach ($slots as $time => $mealId) {
                WeeklyMenu::create(['day'=>$day, 'meal_id'=>$mealId, 'meal_time'=>$time, 'is_active'=>true]);
            }
        }
    }
}
