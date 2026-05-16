<?php

namespace App\Http\Controllers;

use App\Models\TeachingSchedule;
use App\Models\Registration;
use App\Models\ExamSchedule;
use App\Models\ExamMark;
use App\Models\Announcement;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $teacherId = session('staff_id');
        
        $mySchedules = TeachingSchedule::with(['course', 'subject'])
            ->where('staff_id', $teacherId)
            ->get();

        $announcements = Announcement::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $stats = [
            'my_subjects' => $mySchedules->count(),
            'total_students' => $this->getTotalStudentsCount($mySchedules),
            'pending_results' => ExamMark::where('status', 'pending')->count(), // Simplified
        ];

        return view('staff.dashboards.teacher', compact('mySchedules', 'announcements', 'stats'));
    }

    public function students(Request $request)
    {
        $teacherId = session('staff_id');
        $subjectId = $request->subject_id;

        $query = Registration::where('status', 'enrolled');

        if ($subjectId) {
            $schedule = TeachingSchedule::where('staff_id', $teacherId)->where('subject_id', $subjectId)->first();
            if ($schedule) {
                $query->where('course_id', $schedule->course_id);
            }
        } else {
            // Get all courses the teacher teaches
            $courseIds = TeachingSchedule::where('staff_id', $teacherId)->pluck('course_id')->toArray();
            $query->whereIn('course_id', $courseIds);
        }

        $students = $query->paginate(20);
        $mySubjects = TeachingSchedule::with('subject')->where('staff_id', $teacherId)->get();

        return view('staff.teacher.students', compact('students', 'mySubjects'));
    }

    public function resultsForm()
    {
        $teacherId = session('staff_id');
        $mySchedules = TeachingSchedule::with(['course', 'subject'])->where('staff_id', $teacherId)->get();
        
        $examSchedules = ExamSchedule::with(['exam', 'subject'])
            ->whereIn('subject_id', $mySchedules->pluck('subject_id'))
            ->where('status', 'scheduled')
            ->get();

        return view('staff.teacher.results-entry', compact('examSchedules'));
    }

    public function fetchStudentsForResults(Request $request)
    {
        $examScheduleId = $request->exam_schedule_id;
        $examSchedule = ExamSchedule::with(['subject', 'course'])->findOrFail($examScheduleId);
        
        $students = Registration::where('course_id', $examSchedule->course_id)
            ->where('status', 'enrolled')
            ->get();

        return view('staff.teacher.results-entry', compact('examSchedule', 'students'));
    }

    public function submitResults(Request $request)
    {
        $request->validate([
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'results' => 'required|array',
            'results.*.registration_id' => 'required|exists:registrations,id',
            'results.*.marks' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($request->results as $result) {
            $grading = $this->calculateGrade($result['marks']);
            
            ExamMark::updateOrCreate(
                [
                    'registration_id' => $result['registration_id'],
                    'exam_schedule_id' => $request->exam_schedule_id,
                ],
                [
                    'marks' => $result['marks'],
                    'grade' => $grading['grade'],
                    'points' => $grading['points'],
                    'status' => 'pending', // Teacher submits, Examination Officer approves
                ]
            );
        }

        return redirect()->route('staff.teacher.dashboard')->with('success', 'Results submitted to Examination Office for review.');
    }

    private function getTotalStudentsCount($schedules)
    {
        $courseIds = $schedules->pluck('course_id')->unique();
        return Registration::whereIn('course_id', $courseIds)->where('status', 'enrolled')->count();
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
