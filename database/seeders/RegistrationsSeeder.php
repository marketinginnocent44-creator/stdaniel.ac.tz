<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Registration;
use App\Models\Course;

class RegistrationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();
        
        if ($courses->isEmpty()) {
            return;
        }

        $registrations = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+255712345678',
                'date_of_birth' => '2000-05-15',
                'gender' => 'Male',
                'address' => '123 Main St',
                'city' => 'Dar es Salaam',
                'state' => 'Dar es Salaam',
                'zip_code' => '10000',
                'program' => 'Diploma',
                'previous_education' => 'High School',
                'message' => 'I am very interested in this course.',
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+255787654321',
                'date_of_birth' => '2001-08-20',
                'gender' => 'Female',
                'address' => '456 Oak Ave',
                'city' => 'Arusha',
                'state' => 'Arusha',
                'zip_code' => '20000',
                'program' => 'Certificate',
                'previous_education' => 'O-Level',
                'message' => 'Looking forward to joining.',
            ],
            [
                'first_name' => 'Peter',
                'last_name' => 'Jones',
                'email' => 'peter.jones@example.com',
                'phone' => '+255765432109',
                'date_of_birth' => '1999-11-10',
                'gender' => 'Male',
                'address' => '789 Pine Rd',
                'city' => 'Dodoma',
                'state' => 'Dodoma',
                'zip_code' => '30000',
                'program' => 'Diploma',
                'previous_education' => 'A-Level',
                'message' => 'Please let me know the start date.',
            ],
        ];

        foreach ($registrations as $regData) {
            $course = $courses->random();
            $regData['course_id'] = $course->id;
            $regData['course_name'] = $course->title;
            
            Registration::create($regData);
        }
    }
}
