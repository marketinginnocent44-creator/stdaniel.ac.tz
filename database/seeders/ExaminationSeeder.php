<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Exam;
use App\Models\ExamVenue;
use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\Staff;
use App\Models\Registration;
use App\Models\ExamSchedule;
use App\Models\ExamMark;
use Illuminate\Support\Facades\Hash;

class ExaminationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create an Examination Officer
        Staff::updateOrCreate(
            ['email' => 'exam@stdaniel.ac.tz'],
            [
                'name' => 'John Exam Officer',
                'password' => Hash::make('password'),
                'role' => 'examination_officer',
                'is_active' => true,
            ]
        );

        // 2. Create Venues
        $venue1 = ExamVenue::create(['name' => 'Main Academic Hall', 'capacity' => 200, 'description' => 'Large hall for general exams']);
        $venue2 = ExamVenue::create(['name' => 'Science Lab A', 'capacity' => 50, 'description' => 'Equipped for practical exams']);
        $venue3 = ExamVenue::create(['name' => 'Room 101', 'capacity' => 30]);

        // 3. Create Exams
        $exam = Exam::create([
            'name' => 'End of Semester 1 Exams 2025',
            'type' => 'regular',
            'academic_year' => '2024/2025',
            'semester' => 1,
            'status' => 'published',
        ]);

        // 4. Create Schedules
        $courses = Course::take(2)->get();
        foreach ($courses as $course) {
            $subjects = CourseSubject::where('course_id', $course->id)->get();
            foreach ($subjects as $subject) {
                $schedule = ExamSchedule::create([
                    'exam_id' => $exam->id,
                    'course_id' => $course->id,
                    'subject_id' => $subject->id,
                    'exam_date' => now()->addDays(rand(1, 10)),
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                    'venue_id' => $venue1->id,
                    'invigilator_id' => 1, // Assuming staff ID 1 exists
                    'status' => 'scheduled',
                ]);

                // 5. Create some marks for enrolled students
                $students = Registration::where('course_id', $course->id)->where('status', 'enrolled')->take(5)->get();
                foreach ($students as $student) {
                    $marks = rand(45, 95);
                    $gradeInfo = $this->calculateGrade($marks);
                    ExamMark::create([
                        'exam_schedule_id' => $schedule->id,
                        'registration_id' => $student->id,
                        'marks' => $marks,
                        'grade' => $gradeInfo['grade'],
                        'points' => $gradeInfo['points'],
                        'status' => 'approved',
                    ]);
                }
            }
        }
    }

    private function calculateGrade($marks)
    {
        if ($marks >= 80) return ['grade' => 'A', 'points' => 5.0];
        if ($marks >= 70) return ['grade' => 'B', 'points' => 4.0];
        if ($marks >= 60) return ['grade' => 'C', 'points' => 3.0];
        if ($marks >= 50) return ['grade' => 'D', 'points' => 2.0];
        return ['grade' => 'F', 'points' => 0.0];
    }
}
