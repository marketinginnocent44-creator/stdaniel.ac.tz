<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;

class UpdateCoursesCategoryIdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if courses have category_old field or category field
        $courses = Course::all();
        
        foreach ($courses as $course) {
            // Skip if already has category_id
            if ($course->category_id) {
                continue;
            }
            
            // Try to get category name from category_old or category field
            $categoryName = null;
            if (isset($course->category_old)) {
                $categoryName = $course->category_old;
            } elseif (isset($course->category)) {
                $categoryName = $course->category;
            }
            
            if ($categoryName) {
                $category = Category::where('name', $categoryName)->first();
                
                if ($category) {
                    $course->category_id = $category->id;
                    $course->save();
                    echo "Updated course: {$course->name} -> Category: {$category->name}\n";
                }
            }
        }
        
        echo "\nTotal courses updated: " . Course::whereNotNull('category_id')->count() . "\n";
    }
}
