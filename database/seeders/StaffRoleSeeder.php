<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffRoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'chancellor' => 'Chancellor Office',
            'vice_chancellor' => 'Vice Chancellor',
            'secretary' => 'Secretary Office',
            'accountant' => 'Accountant Office',
            'admission' => 'Admission Office',
            'warden' => 'Hostel Warden',
            'examination' => 'Examination Office',
            'workshop' => 'Workshop Manager',
            'computer_lab' => 'Computer Lab Tech',
            'library' => 'Librarian'
        ];

        foreach ($roles as $role => $name) {
            $email = str_replace('_', '', $role) . '@stdaniel.ac.tz';
            Staff::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => bcrypt('password123'),
                    'role' => $role,
                    'is_active' => true
                ]
            );
        }
    }
}
