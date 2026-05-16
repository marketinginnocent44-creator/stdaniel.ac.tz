<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\ExamMark;
use App\Models\ExamMisconduct;
use App\Models\Registration;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ExaminationOfficerController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_exams' => Exam::count(),
            'upcoming_exams' => ExamSchedule::where('exam_date', '>=', now())->count(),
            'pending_results' => ExamMark::where('status', 'pending')->count(),
            'misconduct_cases' => ExamMisconduct::where('status', 'reported')->count(),
            'total_students' => Registration::where('status', 'enrolled')->count(),
            'total_registered' => Registration::count(),
        ];

        $recent_exams = Exam::orderBy('created_at', 'desc')->take(5)->get();
        $upcoming_schedules = ExamSchedule::with(['exam', 'course', 'subject', 'venue', 'invigilator'])
            ->where('exam_date', '>=', now())
            ->orderBy('exam_date', 'asc')
            ->take(5)
            ->get();

        return view('staff.exam.dashboard', compact('stats', 'recent_exams', 'upcoming_schedules'));
    }

    public function reports()
    {
        return view('staff.exam.reports');
    }

    public function export($type)
    {
        // Export logic will go here
        return back()->with('success', "Exporting $type report...");
    }

    public function teachers()
    {
        $teachers = Staff::where('role', 'teacher')->orderBy('name')->paginate(15);
        return view('staff.exam.teachers.index', compact('teachers'));
    }

    public function createTeacher()
    {
        return view('staff.exam.teachers.create');
    }

    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:staff,employee_id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required|string|max:20',
            'specialization' => 'required|string|max:255',
            'address' => 'nullable|string',
            'joining_date' => 'required|date',
            'password' => 'required|min:8|confirmed',
        ]);

        $validated['role'] = 'teacher';
        $validated['password'] = Hash::make($validated['password']);

        Staff::create($validated);

        return redirect()->route('staff.exam.teachers.index')->with('success', 'Teacher account created successfully');
    }
}
