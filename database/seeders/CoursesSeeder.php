<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;

class CoursesSeeder extends Seeder
{
    public function run(): void
    {
        $beauty = Category::where('slug', 'beauty-therapy-programs')->first();
        $printing = Category::where('slug', 'printing-programs')->first();
        $computer = Category::where('slug', 'computer-programs')->first();
        $general = Category::where('slug', 'general-courses')->first();

        $courses = [
            // Beauty and Therapy Programs
            ['name' => 'Hair Dressing', 'code' => 'HRD001', 'category_id' => $beauty->id, 'description' => 'Professional hair styling, cutting, coloring and treatment techniques', 'duration' => '4 Months', 'order' => 1, 'is_active' => true, 'fee' => 500000, 'semesters' => 2, 'installment_1' => 300000, 'installment_2' => 200000],
            ['name' => 'Intro to Beauty therapy', 'code' => 'IBT001', 'category_id' => $beauty->id, 'description' => 'Introduction to beauty therapy and skincare', 'duration' => '3 Months', 'order' => 2, 'is_active' => true, 'fee' => 250000, 'semesters' => 1, 'installment_1' => 250000, 'installment_2' => 0],
            ['name' => 'Salon Management', 'code' => 'SMG001', 'category_id' => $beauty->id, 'description' => 'Managing a beauty salon business', 'duration' => '3 Months', 'order' => 3, 'is_active' => true, 'fee' => 200000, 'semesters' => 1, 'installment_1' => 200000, 'installment_2' => 0],
            ['name' => 'Health and Safety', 'code' => 'HSS001', 'category_id' => $beauty->id, 'description' => 'Health and safety in the workplace', 'duration' => '2 Months', 'order' => 4, 'is_active' => true, 'fee' => 100000, 'semesters' => 1, 'installment_1' => 100000, 'installment_2' => 0],
            ['name' => 'Life skills', 'code' => 'LSK001', 'category_id' => $beauty->id, 'description' => 'Personal development and life skills', 'duration' => '2 Months', 'order' => 5, 'is_active' => true, 'fee' => 100000, 'semesters' => 1, 'installment_1' => 100000, 'installment_2' => 0],
            ['name' => 'Client Consultation', 'code' => 'CCS001', 'category_id' => $beauty->id, 'description' => 'Client consultation and communication skills', 'duration' => '2 Months', 'order' => 6, 'is_active' => true, 'fee' => 100000, 'semesters' => 1, 'installment_1' => 100000, 'installment_2' => 0],
            ['name' => 'Entrepreneurship', 'code' => 'ENT001', 'category_id' => $general->id, 'description' => 'Business and entrepreneurship skills', 'duration' => '3 Months', 'order' => 7, 'is_active' => true, 'fee' => 150000, 'semesters' => 1, 'installment_1' => 150000, 'installment_2' => 0],

            // Printing Programs
            ['name' => 'Screen printing', 'code' => 'SPR001', 'category_id' => $printing->id, 'description' => 'Screen printing techniques and processes', 'duration' => '3 Months', 'order' => 8, 'is_active' => true, 'fee' => 350000, 'semesters' => 1, 'installment_1' => 350000, 'installment_2' => 0],
            ['name' => 'Basic Printing Techniques', 'code' => 'BPT001', 'category_id' => $printing->id, 'description' => 'Fundamentals of printing technology', 'duration' => '3 Months', 'order' => 9, 'is_active' => true, 'fee' => 300000, 'semesters' => 1, 'installment_1' => 300000, 'installment_2' => 0],
            ['name' => 'Offset Printing', 'code' => 'OFP001', 'category_id' => $printing->id, 'description' => 'Offset printing operations', 'duration' => '4 Months', 'order' => 10, 'is_active' => true, 'fee' => 450000, 'semesters' => 2, 'installment_1' => 250000, 'installment_2' => 200000],
            ['name' => 'DTF Printing', 'code' => 'DTF001', 'category_id' => $printing->id, 'description' => 'Direct to Film printing', 'duration' => '3 Months', 'order' => 11, 'is_active' => true, 'fee' => 400000, 'semesters' => 1, 'installment_1' => 400000, 'installment_2' => 0],
            ['name' => 'UV DTF Printing', 'code' => 'UVD001', 'category_id' => $printing->id, 'description' => 'UV Direct to Film printing', 'duration' => '3 Months', 'order' => 12, 'is_active' => true, 'fee' => 500000, 'semesters' => 1, 'installment_1' => 500000, 'installment_2' => 0],
            ['name' => 'Digital Printing', 'code' => 'DGP001', 'category_id' => $printing->id, 'description' => 'Digital printing technology', 'duration' => '3 Months', 'order' => 13, 'is_active' => true, 'fee' => 350000, 'semesters' => 1, 'installment_1' => 350000, 'installment_2' => 0],

            // Computer Programs
            ['name' => 'Graphics for printing', 'code' => 'GFP001', 'category_id' => $computer->id, 'description' => 'Graphic design for print media and computer-based graphics', 'duration' => '4 Months', 'order' => 14, 'is_active' => true, 'fee' => 400000, 'semesters' => 2, 'installment_1' => 250000, 'installment_2' => 150000],
            ['name' => 'BASIC COMPUTER', 'code' => 'BCC001', 'category_id' => $computer->id, 'description' => 'Basic computer literacy and foundational software skills', 'duration' => '3 Months', 'order' => 15, 'is_active' => true, 'fee' => 250000, 'semesters' => 1, 'installment_1' => 250000, 'installment_2' => 0],
            ['name' => 'ADVANCED COMPUTER', 'code' => 'ACC001', 'category_id' => $computer->id, 'description' => 'Advanced computer applications and complex software usage', 'duration' => '3 Months', 'order' => 16, 'is_active' => true, 'fee' => 350000, 'semesters' => 1, 'installment_1' => 350000, 'installment_2' => 0],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }

        // Additional courses for new categories
        $food = Category::firstOrCreate(['slug' => 'food-production'], ['name' => 'Food Production Programs', 'order' => 5, 'is_active' => true]);
        $electronics = Category::firstOrCreate(['slug' => 'electronics'], ['name' => 'Electronics Programs', 'order' => 6, 'is_active' => true]);
        $crafts = Category::firstOrCreate(['slug' => 'arts-crafts'], ['name' => 'Arts & Crafts Programs', 'order' => 7, 'is_active' => true]);

        $additionalCourses = [
            ['name' => 'Artificial Intelligence', 'code' => 'AI001', 'category_id' => $computer->id, 'description' => 'Introduction to AI concepts, machine learning, and intelligent systems', 'duration' => '4 Months', 'order' => 17, 'is_active' => true, 'fee' => 600000, 'semesters' => 2, 'installment_1' => 350000, 'installment_2' => 250000],
            ['name' => 'Cake Production', 'code' => 'CP001', 'category_id' => $food->id, 'description' => 'Professional cake baking, decorating, and pastry production techniques', 'duration' => '3 Months', 'order' => 1, 'is_active' => true, 'fee' => 350000, 'semesters' => 1, 'installment_1' => 350000, 'installment_2' => 0],
            ['name' => 'Phone Maintenance', 'code' => 'PM001', 'category_id' => $electronics->id, 'description' => 'Smartphone repair, diagnostics, and hardware maintenance', 'duration' => '2 Months', 'order' => 1, 'is_active' => true, 'fee' => 250000, 'semesters' => 1, 'installment_1' => 250000, 'installment_2' => 0],
            ['name' => 'Gift Processing', 'code' => 'GP001', 'category_id' => $crafts->id, 'description' => 'Creative gift wrapping, packaging, and decorative arts', 'duration' => '2 Months', 'order' => 1, 'is_active' => true, 'fee' => 200000, 'semesters' => 1, 'installment_1' => 200000, 'installment_2' => 0],
        ];

        foreach ($additionalCourses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}