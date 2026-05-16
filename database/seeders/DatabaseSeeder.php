<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            CategoriesSeeder::class,
            CoursesSeeder::class,
            UpdateCoursesCategoryIdSeeder::class,
            StaffRoleSeeder::class,
            StaffSeeder::class,
            NewsSeeder::class,
            RegistrationsSeeder::class,
        ]);

        // Create a test student/User account with a known password
        \App\Models\User::updateOrCreate(
            ['email' => 'teststudent@stdaniel.ac.tz'],
            [
                'name' => 'Test Student',
                'email' => 'teststudent@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
            ]
        );

        // Create a superadmin user account (developer login)
        \App\Models\User::updateOrCreate(
            ['email' => 'superadmin@stdaniel.ac.tz'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
