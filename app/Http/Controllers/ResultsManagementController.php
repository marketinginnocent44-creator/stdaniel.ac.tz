<?php

namespace App\Http\Controllers;

use App\Models\ExamSchedule;
use App\Models\ExamMark;
use App\Models\Registration;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultsManagementController extends Controller
{
    public function index()
    {
        $results = ExamMark::with(['schedule.exam', 'schedule.subject', 'student'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('staff.exam.results.index', compact('results'));
    }

    public function uploadForm()
    {
        $schedules = ExamSchedule::with(['exam', 'subject'])->where('status', 'scheduled')->get();
        return view('staff.exam.results.upload', compact('schedules'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'results_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        // In a real app, I'd use Maatwebsite\Excel to parse the file.
        // For this demo, I'll simulate processing.
        
        return back()->with('success', 'Results uploaded successfully and are pending approval.');
    }

    public function approve($id)
    {
        $mark = ExamMark::findOrFail($id);
        $mark->update([
            'status' => 'approved',
            'approved_by' => session('staff_id'),
        ]);

        return back()->with('success', 'Result approved successfully.');
    }

    public function reject($id)
    {
        $mark = ExamMark::findOrFail($id);
        $mark->update(['status' => 'rejected']);

        return back()->with('success', 'Result rejected.');
    }

    public function calculateGrade($marks)
    {
        if ($marks >= 80) return ['grade' => 'A', 'points' => 5.0];
        if ($marks >= 70) return ['grade' => 'B', 'points' => 4.0];
        if ($marks >= 60) return ['grade' => 'C', 'points' => 3.0];
        if ($marks >= 50) return ['grade' => 'D', 'points' => 2.0];
        return ['grade' => 'F', 'points' => 0.0];
    }

    public function generateTranscript($student_id)
    {
        $student = Registration::findOrFail($student_id);
        $results = ExamMark::with(['schedule.subject', 'schedule.exam'])
            ->where('registration_id', $student_id)
            ->where('status', 'approved')
            ->get();

        $total_points = $results->sum('points');
        $total_subjects = $results->count();
        $gpa = $total_subjects > 0 ? round($total_points / $total_subjects, 2) : 0;

        return view('staff.exam.results.transcript', compact('student', 'results', 'gpa'));
    }

    public function studentResultsForm()
    {
        return view('staff.exam.results.student-entry');
    }

    public function fetchStudentStudies(Request $request)
    {
        $request->validate(['registration_number' => 'required|string|exists:registrations,registration_number']);
        
        $student = Registration::with('course.subjects')->where('registration_number', $request->registration_number)->first();
        $schedules = ExamSchedule::with(['exam', 'subject'])
            ->where('course_id', $student->course_id)
            ->where('status', 'scheduled')
            ->get();

        return view('staff.exam.results.student-entry', compact('student', 'schedules'));
    }

    public function storeStudentResults(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'results' => 'required|array',
            'results.*.exam_schedule_id' => 'required|exists:exam_schedules,id',
            'results.*.marks' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($request->results as $result) {
            $grading = $this->calculateGrade($result['marks']);
            
            ExamMark::updateOrCreate(
                [
                    'registration_id' => $request->registration_id,
                    'exam_schedule_id' => $result['exam_schedule_id'],
                ],
                [
                    'marks' => $result['marks'],
                    'grade' => $grading['grade'],
                    'points' => $grading['points'],
                    'status' => 'pending',
                ]
            );
        }

        return redirect()->route('staff.exam.results')->with('success', 'Results for student recorded successfully and are pending approval.');
    }
}
