<?php

namespace App\Http\Controllers;

use App\Models\ExamMark;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamAnalyticsController extends Controller
{
    public function index()
    {
        // Pass/Fail Statistics
        $pass_fail = ExamMark::select(
            DB::raw("SUM(CASE WHEN marks >= 50 THEN 1 ELSE 0 END) as passes"),
            DB::raw("SUM(CASE WHEN marks < 50 THEN 1 ELSE 0 END) as fails")
        )->first();

        // GPA Trends (simplified)
        $gpa_trends = ExamMark::select(
                DB::raw("AVG(points) as avg_gpa"),
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Department/Course Performance
        $course_performance = ExamMark::join('exam_schedules', 'exam_marks.exam_schedule_id', '=', 'exam_schedules.id')
            ->join('courses', 'exam_schedules.course_id', '=', 'courses.id')
            ->select('courses.name', DB::raw('AVG(exam_marks.marks) as avg_marks'))
            ->groupBy('courses.name')
            ->get();

        // Students at risk (GPA < 2.0)
        $at_risk = ExamMark::select('registration_id', DB::raw('AVG(points) as gpa'))
            ->groupBy('registration_id')
            ->having('gpa', '<', 2.0)
            ->with('student')
            ->get();

        return view('staff.exam.analytics.index', compact('pass_fail', 'gpa_trends', 'course_performance', 'at_risk'));
    }
}
