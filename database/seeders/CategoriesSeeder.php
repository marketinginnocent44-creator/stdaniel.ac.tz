<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Computer Programs',
                'slug' => 'computer-programs',
                'icon' => 'fa-laptop-code',
                'description' => 'Computer and graphics software programs',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Printing Programs',
                'slug' => 'printing-programs',
                'icon' => 'fa-print',
                'description' => 'Printing techniques and technology programs',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Beauty and Therapy Programs',
                'slug' => 'beauty-therapy-programs',
                'icon' => 'fa-spa',
                'description' => 'Hairdressing, therapy, and salon management programs',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'General Courses',
                'slug' => 'general-courses',
                'icon' => 'fa-book-open',
                'description' => 'Mandatory common subjects for all students',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}