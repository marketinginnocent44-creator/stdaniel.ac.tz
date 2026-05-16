<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Staff;
use App\Models\Course;
use App\Models\News;
use App\Models\InvoiceRequest;
use App\Models\Appointment;
use App\Models\AdmissionMessage;
use App\Models\GoverningCouncilDecision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SecretaryController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_students' => Registration::where('status', 'accepted')->count(),
            'pending_applications' => Registration::where('status', 'pending')->count(),
            'total_applications' => Registration::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', Carbon::today())->count(),
            'pending_requests' => AdmissionMessage::where('sender_type', '!=', 'staff')->where('is_read', 0)->count(),
        ];

        $recentApplications = Registration::with('course')->latest()->take(5)->get();
        $recentStudents = Registration::where('status', 'accepted')->with('course')->latest()->take(5)->get();
        
        return view('staff.secretary.dashboard', compact('stats', 'recentApplications', 'recentStudents'));
    }

    public function students(Request $request)
    {
        $staff_role = session('staff_role');

        if ($staff_role !== 'secretary' && $staff_role !== 'admin') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'You do not have permission to access student records.');
        }

        if ($staff_role === 'secretary') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'Privacy Restriction: Individual student dossiers are not accessible to the Secretary Office.');
        }

        $query = Registration::with(['course.category', 'user']);
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }
        
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->course) {
            $query->where('course_id', $request->course);
        }
        
        $students = $query->orderBy('created_at', 'desc')->paginate(20);
        $courses = Course::with('category')->where('is_active', true)->whereNotNull('category_id')->get();
        
        return view('staff.secretary.students', compact('students', 'courses'));
    }

    public function viewStudent($id)
    {
        $staff_role = session('staff_role');

        if ($staff_role !== 'secretary' && $staff_role !== 'admin') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'You do not have permission to access student profiles.');
        }

        if ($staff_role === 'secretary') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'Privacy Restriction: Detailed student profiles are restricted to authorized Admission Officers only.');
        }
        $student = Registration::with(['course.category', 'user'])->findOrFail($id);
        return view('staff.secretary.student-view', compact('student'));
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Registration::findOrFail($id);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
        ]);
        
        $student->update($validated);
        
        return redirect()->back()->with('success', 'Student record updated successfully');
    }

    public function admissions(Request $request)
    {
        $staff_role = session('staff_role');
        
        $stats = [
            'pending' => Registration::where('status', 'pending')->count(),
            'accepted' => Registration::where('status', 'accepted')->count(),
            'rejected' => Registration::where('status', 'rejected')->count(),
        ];

        // If secretary, return only stats with an indicator that the list is restricted
        if ($staff_role === 'secretary') {
            $registrations = collect([]); // Empty list for security
            return view('staff.secretary.admissions', compact('registrations', 'stats'))->with('is_restricted', true);
        }

        $query = Registration::with('course');
        
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $registrations = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $stats = [
            'pending' => Registration::where('status', 'pending')->count(),
            'accepted' => Registration::where('status', 'accepted')->count(),
            'rejected' => Registration::where('status', 'rejected')->count(),
        ];
        
        return view('staff.secretary.admissions', compact('registrations', 'stats'));
    }

    /**
     * @param  int  $id
     */
    public function approveStudent($id)
    {
        $staff_role = session('staff_role');

        if ($staff_role !== 'secretary' && $staff_role !== 'admin') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'You do not have permission to perform this action.');
        }

        $student = Registration::findOrFail($id);
        $student->update([
            'status' => 'accepted',
            'admission_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Student admitted successfully');
    }

    public function rejectStudent(Request $request, $id)
    {
        $staff_role = session('staff_role');

        if ($staff_role !== 'secretary' && $staff_role !== 'admin') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'You do not have permission to perform this action.');
        }

        $student = Registration::findOrFail($id);
        $student->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason ?? 'Not met requirements',
        ]);

        return redirect()->back()->with('success', 'Application rejected');
    }

    public function documents(Request $request)
    {
        $query = Registration::where('status', '!=', 'pending')->with('course');
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        
        $students = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('staff.secretary.documents', compact('students'));
    }

    public function uploadDocument(Request $request, $studentId)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'document_type' => 'required|string|max:255',
        ]);
        
        $student = Registration::findOrFail($studentId);
        $file = $request->file('document');
        $filename = $student->id . '_' . $request->document_type . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('student_documents', $filename);
        
        return redirect()->back()->with('success', 'Document uploaded successfully');
    }

    public function appointments(Request $request)
    {
        return view('staff.secretary.appointments');
    }

    public function createAppointment(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'student_id' => 'required|exists:registrations,id',
            'date' => 'required|date',
            'time' => 'required',
            'description' => 'nullable|string',
        ]);
        
        return redirect()->back()->with('success', 'Appointment scheduled successfully');
    }

    public function requests(Request $request)
    {
        $query = Registration::with('course');
        
        $requests = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('staff.secretary.requests', compact('requests'));
    }

    public function processRequest(Request $request, $id)
    {
        $student = Registration::findOrFail($id);
        
        $student->update([
            'notes' => $request->notes ?? $student->notes,
        ]);
        
        return redirect()->back()->with('success', 'Request processed successfully');
    }

    public function reports(Request $request)
    {
        $dateFrom = $request->date_from ?? date('Y-01-01');
        $dateTo = $request->date_to ?? date('Y-12-31');
        
        $admissionsData = Registration::whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->get();
        
        $statusData = Registration::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();
        
        $coursesData = Registration::with('course')
            ->where('status', 'accepted')
            ->selectRaw('course_id, COUNT(*) as count')
            ->groupBy('course_id')
            ->get();
        
        return view('staff.secretary.reports', compact('admissionsData', 'statusData', 'coursesData'));
    }

    public function exportReport(Request $request)
    {
        $type = $request->type ?? 'students';
        
        if ($type == 'students') {
            $students = Registration::where('status', 'accepted')->with('course')->get();
            $filename = 'students_export_' . date('Ymd') . '.csv';
            
            $headers = ['Name', 'Email', 'Phone', 'Course', 'Status', 'Admission Date'];
            
            return response()->stream(function() use ($students, $headers) {
                echo implode(',', $headers) . "\n";
                foreach ($students as $s) {
                    echo "{$s->first_name} {$s->last_name},{$s->email},{$s->phone},{$s->course->name},{$s->status},{$s->admission_date}\n";
                }
            }, 200, ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="' . $filename . '"']);
        }
        
        return redirect()->back();
    }

    public function notifications()
    {
        $notifications = [
            'new_applications' => Registration::where('status', 'pending')->count(),
            'pending_requests' => 0,
            'today_appointments' => 0,
        ];
        
        return view('staff.secretary.notifications', compact('notifications'));
    }

    public function search(Request $request)
    {
        $query = $request->q ?? '';
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $results = Registration::where(function($q) use ($query) {
            $q->where('first_name', 'like', "%{$query}%")
              ->orWhere('last_name', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%");
        })->limit(10)->get(['id', 'first_name', 'last_name', 'email', 'status']);
        
        return response()->json($results);
    }

    public function staffMembers(Request $request)
    {
        $staff_role = session('staff_role');

        if ($staff_role !== 'admin') {
            return redirect()->route('staff.secretary.dashboard')->with('error', 'You do not have permission to view the staff directory.');
        }

        $query = Staff::where('is_active', true);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%")
                  ->orWhere('employee_id', 'like', "%{$request->search}%");
            });
        }

        if ($request->role && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        $staff = $query->orderBy('name', 'asc')->paginate(20);
        $roles = Staff::select('role')->where('is_active', true)->distinct()->pluck('role');

        return view('staff.secretary.staff-members', compact('staff', 'roles'));
    }

    public function announcements()
    {
        $announcements = \App\Models\Announcement::orderBy('created_at', 'desc')->paginate(20);
        return view('staff.secretary.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'event_date' => 'nullable|date',
            'sender_office' => 'nullable|string|max:255',
        ]);

        \App\Models\Announcement::create([
            'message' => $request->message,
            'event_date' => $request->event_date,
            'sender_office' => $request->sender_office ?? 'Secretary Office',
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Announcement posted successfully');
    }

    public function toggleAnnouncement($id)
    {
        $announcement = \App\Models\Announcement::findOrFail($id);
        $announcement->is_active = !$announcement->is_active;
        $announcement->save();

        return redirect()->back()->with('success', 'Announcement status toggled');
    }

    public function updateAnnouncement(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
            'event_date' => 'nullable|date',
            'sender_office' => 'nullable|string|max:255',
        ]);

        $announcement = \App\Models\Announcement::findOrFail($id);
        $announcement->update([
            'message' => $request->message,
            'event_date' => $request->event_date,
            'sender_office' => $request->sender_office ?? 'Secretary Office',
        ]);

        return redirect()->back()->with('success', 'Announcement updated successfully');
    }

    public function deleteAnnouncement($id)
    {
        $announcement = \App\Models\Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->back()->with('success', 'Announcement deleted');
    }

    public function councilDecisions()
    {
        $decisions = GoverningCouncilDecision::orderBy('meeting_date', 'desc')->paginate(20);
        return view('staff.secretary.council-decisions', compact('decisions'));
    }

    public function storeCouncilDecision(Request $request)
    {
        $request->validate([
            'meeting_date' => 'required|date',
            'agenda_title' => 'required|string|max:255',
            'decision_summary' => 'required|string',
        ]);

        GoverningCouncilDecision::create([
            'meeting_date' => $request->meeting_date,
            'agenda_title' => $request->agenda_title,
            'decision_summary' => $request->decision_summary,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Council decision recorded and sent to executive offices.');
    }

    public function deleteCouncilDecision($id)
    {
        $decision = GoverningCouncilDecision::findOrFail($id);
        $decision->delete();

        return redirect()->back()->with('success', 'Council decision record removed.');
    }
}