<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Support\Str;

class VocationCoursesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define standard categories
        $beautyCategory = Category::updateOrCreate(
            ['name' => 'Beauty and Therapy Programs'],
            [
                'slug' => Str::slug('Beauty and Therapy Programs'),
                'icon' => 'fa-spa',
                'description' => 'Professional beauty, therapy, and salon management programs.',
                'is_active' => true,
                'order' => 1,
            ]
        );

        $printingCategory = Category::updateOrCreate(
            ['name' => 'Printing Programs'],
            [
                'slug' => Str::slug('Printing Programs'),
                'icon' => 'fa-print',
                'description' => 'Modern printing technologies and graphic production.',
                'is_active' => true,
                'order' => 2,
            ]
        );

        // All 14 Courses arranged strictly in the requested order
        $allCourses = [
            // Beauty subset
            ['name' => 'Hair Dressing', 'code' => 'HB001', 'category_id' => $beautyCategory->id, 'duration' => '4 Months', 'description' => 'Professional hair styling and cutting techniques.'],
            ['name' => 'Intro to Beauty therapy', 'code' => 'HB002', 'category_id' => $beautyCategory->id, 'duration' => '1 Month', 'description' => 'Introduction to fundamental beauty therapy terminology and practices.'],
            ['name' => 'Salon Management', 'code' => 'HB003', 'category_id' => $beautyCategory->id, 'duration' => '3 Months', 'description' => 'Business management and day-to-day operations of a salon.'],
            ['name' => 'Health and Safety', 'code' => 'HB004', 'category_id' => $beautyCategory->id, 'duration' => '1 Month', 'description' => 'Hygiene, health standards, and safety regulations in clinical settings.'],
            ['name' => 'Life skills', 'code' => 'HB005', 'category_id' => $beautyCategory->id, 'duration' => '1 Month', 'description' => 'Personal development, resilience, and professional adaptation skills.'],
            ['name' => 'Client Consultation', 'code' => 'HB006', 'category_id' => $beautyCategory->id, 'duration' => '1 Month', 'description' => 'Client communication, assessment, and recommendation strategies.'],
            ['name' => 'Entrepreneurship', 'code' => 'HB007', 'category_id' => $beautyCategory->id, 'duration' => '2 Months', 'description' => 'Entrepreneurial skills needed to start and sustain a business.'],

            // Printing subset
            ['name' => 'Screen printing', 'code' => 'PT001', 'category_id' => $printingCategory->id, 'duration' => '3 Months', 'description' => 'Traditional and modern screen printing techniques on various media.'],
            ['name' => 'Basic Printing Techniques', 'code' => 'PT002', 'category_id' => $printingCategory->id, 'duration' => '2 Months', 'description' => 'Foundational skills in printing technology and press operations.'],
            ['name' => 'Offset Printing', 'code' => 'PT003', 'category_id' => $printingCategory->id, 'duration' => '4 Months', 'description' => 'Operation and management of offset lithography printing presses.'],
            ['name' => 'DTF Printing', 'code' => 'PT004', 'category_id' => $printingCategory->id, 'duration' => '2 Months', 'description' => 'Direct to Film printing technology primarily for apparel.'],
            ['name' => 'UV DTF Printing', 'code' => 'PT005', 'category_id' => $printingCategory->id, 'duration' => '2 Months', 'description' => 'UV Direct to Film printing applied to hard and irregular surfaces.'],
            ['name' => 'Digital Printing', 'code' => 'PT006', 'category_id' => $printingCategory->id, 'duration' => '3 Months', 'description' => 'Utilization and maintenance of modern digital printing equipment.'],
            ['name' => 'Graphics for printing', 'code' => 'PT007', 'category_id' => $printingCategory->id, 'duration' => '4 Months', 'description' => 'Graphic design fundamentals heavily optimized for print reproduction.'],
        ];

        // Seed them in exact order 1 to 14
        foreach ($allCourses as $index => $courseData) {
            Course::updateOrCreate(
                ['name' => $courseData['name']],
                [
                    'code' => $courseData['code'],
                    'category_id' => $courseData['category_id'],
                    'description' => $courseData['description'],
                    'duration' => $courseData['duration'],
                    'is_active' => true,
                    'order' => $index + 1, // Will strictly be 1 through 14
                ]
            );
        }
    }
}
