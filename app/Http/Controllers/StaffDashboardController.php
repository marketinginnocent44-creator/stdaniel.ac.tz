<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Staff;
use App\Models\Course;
use App\Models\Announcement;
use Carbon\Carbon;

class StaffDashboardController extends Controller
{
    /**
     * Route staff to their specific dashboard based on their role
     */
    public function index()
    {
        // Refresh role from database to ensure session is up to date
        $staff = Staff::find(session('staff_id'));
        if ($staff) {
            session(['staff_role' => $staff->role]);
        }
        
        $role = session('staff_role');
        
        switch ($role) {
            case 'chancellor':
                return redirect()->route('staff.chancellor.dashboard');
            case 'vice_chancellor':
                return $this->viceChancellorDashboard();
            case 'warden':
                return $this->wardenDashboard();
            case 'examination':
            case 'examination_officer':
                return redirect()->route('staff.exam.dashboard');
            case 'workshop':
                return $this->workshopDashboard();
            case 'computer_lab':
                return $this->computerLabDashboard();
            case 'admission':
                return $this->admissionDashboard();
            case 'teacher':
                return redirect()->route('staff.teacher.dashboard');
            case 'library':
                return $this->libraryDashboard();
            case 'secretary':
                return redirect()->route('staff.secretary.dashboard');
            case 'accountant':
                return redirect()->route('staff.accountant.dashboard');
            default:
                // Fallback for Admin or unknown roles
                $totalRegistrations = Registration::count();
                $totalStaff = Staff::count();
                $todayRegistrations = Registration::whereDate('created_at', Carbon::today())->count();
                $recentRegistrations = Registration::with('course')->latest()->take(5)->get();
                $statusCounts = [
                    'pending' => Registration::where('status', 'pending')->count(),
                    'accepted' => Registration::where('status', 'accepted')->count(),
                    'rejected' => Registration::where('status', 'rejected')->count(),
                ];

                return view('staff.dashboard', compact(
                    'totalRegistrations', 
                    'totalStaff', 
                    'todayRegistrations', 
                    'recentRegistrations', 
                    'statusCounts'
                ));
        }
    }

    public function viceChancellorDashboard()
    {
        $councilDecisions = \App\Models\GoverningCouncilDecision::orderBy('meeting_date', 'desc')->get();
        return view('staff.dashboards.vice_chancellor', [
            'stats' => [
                'total_students' => Registration::count(),
                'total_staff' => Staff::count(),
                'active_courses' => Course::where('is_active', true)->whereNotNull('category_id')->count(),
                'pending_decisions' => $councilDecisions->where('status', 'Pending')->count()
            ],
            'councilDecisions' => $councilDecisions
        ]);
    }

    public function wardenDashboard()
    {
        return view('staff.dashboards.warden', [
            'stats' => [
                'total_residents' => 450,
                'available_beds' => 50,
                'pending_requests' => 12,
                'maintenance_issues' => 5
            ]
        ]);
    }

    public function examinationDashboard()
    {
        return view('staff.dashboards.examination', [
            'stats' => [
                'upcoming_exams' => 8,
                'results_pending' => 15,
                'total_students' => Registration::count(),
                'unprocessed_transcripts' => 24
            ]
        ]);
    }

    public function workshopDashboard()
    {
        return view('staff.dashboards.workshop', [
            'stats' => [
                'tools_in_use' => 85,
                'active_projects' => 14,
                'safety_checks' => '100% OK',
                'material_stock' => 'Medium'
            ]
        ]);
    }

    public function computerLabDashboard()
    {
        return view('staff.dashboards.computer_lab', [
            'stats' => [
                'active_workstations' => 45,
                'network_status' => 'Online',
                'help_tickets' => 3,
                'upcoming_labs' => 5
            ]
        ]);
    }

    public function admissionDashboard()
    {
        return view('staff.dashboards.admission', [
            'stats' => [
                'new_applications' => Registration::where('status', 'pending')->count(),
                'accepted_today' => Registration::where('status', 'accepted')->whereDate('updated_at', Carbon::today())->count(),
                'total_enrolled' => Registration::where('status', 'accepted')->count(),
                'queries' => \App\Models\AdmissionMessage::where('sender_type', '!=', 'staff')->where('is_read', false)->count(),
                'registration_window' => \App\Models\Setting::where('key', 'registration_window_open')->first()->value ?? 'closed',
                'next_open_date' => \App\Models\Setting::where('key', 'next_registration_open_date')->first()->value ?? ''
            ]
        ]);
    }

    public function libraryDashboard()
    {
        return view('staff.dashboards.library', [
            'stats' => [
                'books_borrowed' => 120,
                'overdue_books' => 15,
                'new_arrivals' => 45,
                'active_members' => 300
            ]
        ]);
    }

    // Registrar Logic (Inside Admission Dashboard)
    public function policies()
    {
        $policies = \App\Models\Policy::orderBy('created_at', 'desc')->paginate(10);
        return view('staff.admission.policies', compact('policies'));
    }

    public function storePolicy(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'status' => 'required|in:Active,Pending,Expired',
            'description' => 'required|string'
        ]);

        \App\Models\Policy::create([
            'title' => $request->title,
            'category' => $request->category,
            'status' => $request->status,
            'description' => $request->description,
            'submitted_by' => 'Admission Office (Registrar)',
            'last_updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Institutional policy recorded and submitted for executive review.');
    }

    public function deletePolicy($id)
    {
        $policy = \App\Models\Policy::findOrFail($id);
        $policy->delete();
        return redirect()->back()->with('success', 'Policy record removed from registry.');
    }

    public function registrations(Request $request)
    {
        $query = Registration::with(['course', 'batch']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(20);
        $courses = Course::where('is_active', true)->whereNotNull('category_id')->orderBy('name')->get();

        return view('staff.registrations', compact('registrations', 'courses'));
    }

    public function viewRegistration($id)
    {
        $registration = Registration::with(['course', 'user', 'messages', 'documents', 'batch'])->findOrFail($id);
        
        // Mark student messages as read
        \App\Models\AdmissionMessage::where('registration_id', $id)
            ->where('sender_type', '!=', 'staff')
            ->update(['is_read' => true]);
            
        $activeBatches = \App\Models\Batch::where('is_active', true)->latest()->get();
        return view('staff.registration-detail', compact('registration', 'activeBatches'));
    }

    public function acceptRegistration(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);
        
        // Find active batch
        $batchId = $request->batch_id;
        $batch = null;
        
        if ($batchId) {
            $batch = \App\Models\Batch::findOrFail($batchId);
        } else {
            // Try to find the most recently created active batch
            $batch = \App\Models\Batch::where('is_active', true)->latest()->first();
        }
        
        if (!$batch) {
            return redirect()->back()->with('error', 'No active admission batch found. Please create one first in the Batch Management section.');
        }

        // Generate Student ID from Batch
        $nextNumber = $batch->last_number + 1;
        if ($nextNumber < $batch->start_number) $nextNumber = $batch->start_number;
        
        $studentId = $batch->prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        $registration->update([
            'status' => 'accepted',
            'admission_date' => now(),
            'student_id' => $studentId,
            'batch_id' => $batch->id
        ]);
        
        // Update batch last number
        $batch->update(['last_number' => $nextNumber]);
        
        return redirect()->back()->with('success', 'Student accepted and assigned to ' . $batch->name . ' with ID: ' . $studentId);
    }

    public function rejectRegistration($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Student rejected successfully!');
    }

    public function deleteRegistration($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();
        return redirect()->back()->with('success', 'Registration deleted successfully!');
    }

    public function exportRegistrations()
    {
        return redirect()->back()->with('success', 'Export functionality will be implemented soon.');
    }

    public function evaluateRegistration(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Registration evaluated.');
    }

    public function enrollStudent(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Student enrolled.');
    }

    public function verifyDocument(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Document verified.');
    }

    public function rejectDocument(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Document rejected.');
    }

    public function batches()
    {
        $batches = \App\Models\Batch::orderBy('created_at', 'desc')->paginate(10);
        return view('staff.admission.batches', compact('batches'));
    }

    public function storeBatch(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'required|string|max:50',
            'start_number' => 'required|integer|min:1',
            'academic_year' => 'required|integer',
        ]);

        \App\Models\Batch::create([
            'name' => $request->name,
            'prefix' => $request->prefix,
            'start_number' => $request->start_number,
            'last_number' => $request->start_number - 1,
            'academic_year' => $request->academic_year,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'New admission batch created successfully.');
    }

    public function toggleBatch($id)
    {
        $batch = \App\Models\Batch::findOrFail($id);
        $batch->is_active = !$batch->is_active;
        $batch->save();
        return redirect()->back()->with('success', 'Batch status updated.');
    }

    public function deleteBatch($id)
    {
        $batch = \App\Models\Batch::findOrFail($id);
        if ($batch->registrations()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete batch with existing students.');
        }
        $batch->delete();
        return redirect()->back()->with('success', 'Batch removed.');
    }

    public function toggleRegistrationWindow(Request $request)
    {
        $setting = \App\Models\Setting::firstOrCreate(
            ['key' => 'registration_window_open'],
            ['label' => 'Registration Window Status', 'value' => 'closed']
        );
        
        $currentStatus = $setting->value;
        $newStatus = ($currentStatus == 'open') ? 'closed' : 'open';
        
        $setting->value = $newStatus;
        $setting->save();

        if ($newStatus == 'closed' && $request->next_open_date) {
            $dateSetting = \App\Models\Setting::firstOrCreate(
                ['key' => 'next_registration_open_date'],
                ['label' => 'Next Registration Open Date']
            );
            $dateSetting->value = $request->next_open_date;
            $dateSetting->save();
        } elseif ($newStatus == 'open') {
            \App\Models\Setting::where('key', 'next_registration_open_date')->update(['value' => null]);
        }
        
        return redirect()->back()->with('success', 'Public registration window is now ' . strtoupper($newStatus) . '.');
    }

    public function teachers()
    {
        $teachers = Staff::where('role', 'teacher')->orderBy('name')->paginate(15);
        return view('staff.admission.teachers.index', compact('teachers'));
    }

    public function createTeacher()
    {
        return view('staff.admission.teachers.create');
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
        $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);

        Staff::create($validated);

        return redirect()->route('staff.admission.teachers.index')->with('success', 'Teacher account created successfully');
    }

    /**
     * Show all staff members regardless of role (Admission + Admin only)
     */
    public function staffList(Request $request)
    {
        $query = Staff::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('employee_id', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->role_filter && $request->role_filter !== 'all') {
            $query->where('role', $request->role_filter);
        }

        $staff = $query->orderBy('created_at', 'desc')->paginate(20)->appends($request->query());

        // All distinct roles currently in use
        $roles = Staff::select('role')->distinct()->orderBy('role')->pluck('role');

        return view('staff.admission.staff.index', compact('staff', 'roles'));
    }

    /**
     * Show the form to register a new staff/teacher account (Admission + Admin only)
     */
    public function staffCreate()
    {
        $roles = Staff::select('role')->distinct()->orderBy('role')->pluck('role');

        return view('staff.admission.staff.create', compact('roles'));
    }

    /**
     * Store a newly-created staff/teacher account (Admission + Admin only)
     */
    public function staffStore(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:staff,employee_id',
            'name'        => 'required|string|max:255',
            'email'       => [
                'required',
                'email',
                'unique:staff,email',
                'regex:/^[a-zA-Z0-9._%+-]+@stdaniel\.ac\.tz$/',
            ],
            'phone'       => 'required|string|max:20',
            'role'        => 'required|string',
            'specialization' => 'nullable|string|max:255',
            'address'     => 'nullable|string',
            'joining_date' => 'nullable|date',
            'password'    => 'required|min:8|confirmed',
        ], [
            'email.regex' => 'Staff email must end with @stdaniel.ac.tz',
        ]);

        $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        $validated['is_active'] = true;

        Staff::create($validated);

        return redirect()->route('staff.admission.staff.index')
            ->with('success', 'Account created successfully. The user can now log in with ' . $validated['email']);
    }

    public function admissionQueries()
    {
        $queries = \App\Models\AdmissionMessage::with(['registration.course', 'sender'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('staff.admission.queries', compact('queries'));
    }

    public function referredQueries()
    {
        $role = session('staff_role');
        $queries = \App\Models\AdmissionMessage::with(['registration.course', 'sender'])
            ->where('assigned_office', $role)
            ->where('sender_type', '!=', 'staff')
            ->latest()
            ->paginate(15);
            
        return view('staff.shared.referred-queries', compact('queries'));
    }

    public function referredQueryDetail($id)
    {
        $role = session('staff_role');

        // The specific referred message
        $message = \App\Models\AdmissionMessage::with(['registration.course'])
            ->where('id', $id)
            ->where('assigned_office', $role)
            ->firstOrFail();

        $registration = $message->registration;

        // Full conversation thread for this registration
        $thread = \App\Models\AdmissionMessage::where('registration_id', $registration->id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark this message as read
        $message->update(['is_read' => true]);

        return view('staff.shared.referred-query-detail', compact('message', 'registration', 'thread'));
    }

    public function resolveReferredQuery(Request $request, $id)
    {
        $role = session('staff_role');

        $message = \App\Models\AdmissionMessage::where('id', $id)
            ->where('assigned_office', $role)
            ->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:resolved,forwarded',
            'resolution_note' => 'nullable|string|max:1000',
        ]);

        $message->update([
            'is_read' => true,
            'status' => $validated['status'],
            'resolution_note' => $validated['resolution_note'] ?? null,
            'resolved_at' => now(),
            'resolved_by' => session('staff_id'),
        ]);

        return redirect()->route('staff.referred.queries')->with('success', 'Query has been ' . $validated['status'] . ' successfully.');
    }
}
