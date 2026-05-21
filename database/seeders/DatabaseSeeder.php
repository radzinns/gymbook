<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use App\Models\GymClass;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $adminRole  = Role::create(['name' => 'admin']);
        $memberRole = Role::create(['name' => 'member']);

        // Admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@gym.com',
            'password' => Hash::make('password'),
            'role_id'  => $adminRole->id,
        ]);

        // Member user
        User::create([
            'name'     => 'John Member',
            'email'    => 'member@gym.com',
            'password' => Hash::make('password'),
            'role_id'  => $memberRole->id,
        ]);

        // Categories
        $categories = ['Yoga', 'CrossFit', 'Pilates', 'Spinning', 'Boxing'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // Sample classes
        GymClass::create([
            'title'       => 'Morning Yoga',
            'description' => 'Start your day with relaxing yoga.',
            'category_id' => 1,
            'instructor'  => 'Sarah Johnson',
            'schedule_at' => now()->addDays(2)->setTime(8, 0),
            'capacity'    => 15,
        ]);

        GymClass::create([
            'title'       => 'CrossFit Blast',
            'description' => 'High intensity full body workout.',
            'category_id' => 2,
            'instructor'  => 'Mike Torres',
            'schedule_at' => now()->addDays(3)->setTime(10, 0),
            'capacity'    => 10,
        ]);

        GymClass::create([
            'title'       => 'Core Pilates',
            'description' => 'Strengthen your core with guided pilates.',
            'category_id' => 3,
            'instructor'  => 'Anna Kalnina',
            'schedule_at' => now()->addDays(4)->setTime(9, 0),
            'capacity'    => 12,
        ]);

        GymClass::create([
            'title'       => 'Evening Spinning',
            'description' => 'High energy indoor cycling session.',
            'category_id' => 4,
            'instructor'  => 'Tom Berzins',
            'schedule_at' => now()->addDays(5)->setTime(18, 0),
            'capacity'    => 20,
        ]);

        GymClass::create([
            'title'       => 'Boxing Basics',
            'description' => 'Learn the fundamentals of boxing.',
            'category_id' => 5,
            'instructor'  => 'Mike Torres',
            'schedule_at' => now()->addDays(6)->setTime(11, 0),
            'capacity'    => 8,
        ]);
    }
}
