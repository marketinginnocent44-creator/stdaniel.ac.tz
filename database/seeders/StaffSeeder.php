<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staff = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Admission Officer',
                'email' => 'admission@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'admission',
                'is_active' => true,
            ],
            [
                'name' => 'Secretary Office',
                'email' => 'secretary@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'secretary',
                'is_active' => true,
            ],
            [
                'name' => 'Accountant Office',
                'email' => 'accountant@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'accountant',
                'is_active' => true,
            ],
            [
                'name' => 'Bursar Office',
                'email' => 'bursar@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'bursar',
                'is_active' => true,
            ],
            [
                'name' => 'Examination Office',
                'email' => 'examination@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'examination_officer',
                'is_active' => true,
            ],
            [
                'name' => 'Library Office',
                'email' => 'library@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'library',
                'is_active' => true,
            ],
            [
                'name' => 'Staff Member',
                'email' => 'staff@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'is_active' => true,
            ],
            [
                'name' => 'Chancellor Office',
                'email' => 'chancellor@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'chancellor',
                'is_active' => true,
            ],
            [
                'name' => 'Vice Chancellor',
                'email' => 'vicechancellor@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'vice_chancellor',
                'is_active' => true,
            ],
            [
                'name' => 'Hostel Warden',
                'email' => 'warden@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'warden',
                'is_active' => true,
            ],
            [
                'name' => 'Workshop Manager',
                'email' => 'workshop@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'workshop',
                'is_active' => true,
            ],
            [
                'name' => 'Computer Lab Tech',
                'email' => 'computerlab@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'computer_lab',
                'is_active' => true,
            ],
            [
                'name' => 'Teacher',
                'email' => 'teacher@stdaniel.ac.tz',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'is_active' => true,
            ],
        ];

        foreach ($staff as $s) {
            Staff::updateOrCreate(
                ['email' => $s['email']],
                $s
            );
        }
    }
}
