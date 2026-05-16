<?php

namespace App\Http\Controllers;

use App\Models\ExamMisconduct;
use App\Models\ExamSchedule;
use App\Models\Registration;
use Illuminate\Http\Request;

class MisconductController extends Controller
{
    public function index()
    {
        $misconducts = ExamMisconduct::with(['schedule.exam', 'schedule.subject', 'student', 'reporter'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        $schedules = ExamSchedule::with(['exam', 'subject'])->get();
        $students = Registration::where('status', 'enrolled')->get();
        
        return view('staff.exam.misconduct.index', compact('misconducts', 'schedules', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'registration_id' => 'required|exists:registrations,id',
            'incident_type' => 'required|string',
            'description' => 'required|string',
            'supporting_documents' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('supporting_documents')) {
            $path = $request->file('supporting_documents')->store('misconduct_docs', 'public');
            $validated['supporting_documents'] = $path;
        }

        $validated['reported_by'] = session('staff_id');
        
        ExamMisconduct::create($validated);

        return redirect()->route('staff.exam.misconduct')->with('success', 'Misconduct incident reported successfully');
    }

    public function update(Request $request, $id)
    {
        $misconduct = ExamMisconduct::findOrFail($id);
        
        $validated = $request->validate([
            'decision' => 'required|string',
            'status' => 'required|in:under_investigation,resolved,dismissed',
        ]);

        $misconduct->update($validated);

        return redirect()->route('staff.exam.misconduct')->with('success', 'Misconduct case updated');
    }
}
