<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Setting;
use App\Models\Course;
use App\Models\News;
use App\Models\InvoiceRequest;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getSharedData()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // Ensure mission and vision are available from database settings
        $settings['mission'] = $settings['mission'] ?? 'To provide better vocational and training education that answers the technological and skilled needs.';
        $settings['vision'] = $settings['vision'] ?? 'Training youths latest technology practically to fit self employment agenda.';
        
        $courses = Course::with('category')
            ->whereNotNull('category_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
            
        $coursesByCategory = $courses->filter(function($course) {
            return $course->category !== null && is_object($course->category) && $course->category->is_active;
        })->groupBy(function($course) {
            return $course->category->id;
        })->mapWithKeys(function($groupedCourses) {
            $categoryName = $groupedCourses->first()->category->name;
            return [$categoryName => $groupedCourses];
        });

        $allCourses = $courses->map(function($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'category' => $course->category ? ['name' => $course->category->name] : null
            ];
        });

        $mandatoryCourse = Course::where('code', 'ENT001')->first();
        $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';

        return compact('settings', 'coursesByCategory', 'mandatoryCourse', 'allCourses', 'windowStatus');
    }

    public function home()
    {
        $data = $this->getSharedData();
        $data['news'] = News::active()->ordered()->take(5)->get();
        
        $allAnnouncements = \App\Models\Announcement::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
            
        $data['tickerAnnouncements'] = $allAnnouncements;
        
        // Filter for events with dates for the sidebar
        $data['eventAnnouncements'] = $allAnnouncements->whereNotNull('event_date')
            ->sortBy('event_date')
            ->take(3);

        $data['windowStatus'] = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';
            
        return view('college.home', $data);
    }

    public function aboutOverview()
    {
        $data = $this->getSharedData();
        return view('college.about-overview', $data);
    }

    public function aboutCampus()
    {
        $data = $this->getSharedData();
        return view('college.about-campus', $data);
    }

    public function missionVision()
    {
        $data = $this->getSharedData();
        return view('college.mission-values', $data);
    }

    public function history()
    {
        $data = $this->getSharedData();
        return view('college.history', $data);
    }

    public function aboutCourses()
    {
        $data = $this->getSharedData();
        return view('college.about-courses', $data);
    }

    public function chancellor()
    {
        $data = $this->getSharedData();
        return view('college.chancellor', $data);
    }

    public function viceChancellor()
    {
        $data = $this->getSharedData();
        return view('college.vice-chancellor', $data);
    }

    public function secretaryWarden()
    {
        $data = $this->getSharedData();
        return view('college.secretary-warden', $data);
    }

    public function library()
    {
        $data = $this->getSharedData();
        return view('college.library', $data);
    }

    public function examination()
    {
        $data = $this->getSharedData();
        
        $currentExam = \App\Models\Exam::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->first();
            
        $data['currentSchedules'] = collect();
        if ($currentExam) {
            $data['currentSchedules'] = \App\Models\ExamSchedule::with(['exam', 'course.category', 'venue'])
                ->where('exam_id', $currentExam->id)
                ->orderBy('exam_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->get();
        }
        
        $data['teachingSchedules'] = \App\Models\TeachingSchedule::with(['course', 'subject', 'teacher'])
            ->get()
            ->groupBy(function($item) {
                return $item->course->name ?? 'Unassigned Program';
            });
        
        return view('college.examination', $data);
    }

    public function workshop()
    {
        $data = $this->getSharedData();
        return view('college.workshop', $data);
    }

    public function admissionApply()
    {
        $data = $this->getSharedData();
        $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';
        
        if ($windowStatus !== 'open') {
            return view('college.registration-closed', $data);
        }
        
        return view('college.admission-apply', $data);
    }

    public function howToApply()
    {
        $data = $this->getSharedData();
        return view('college.how-to-apply', $data);
    }

    public function studentFees()
    {
        $data = $this->getSharedData();
        return view('college.student-fees', $data);
    }

    public function programs()
    {
        $data = $this->getSharedData();
        return view('college.programs', $data);
    }

    public function facilities()
    {
        $data = $this->getSharedData();
        
        $facilityTypes = ['library', 'lab', 'sports', 'cafeteria', 'hostel', 'auditorium'];
        $data['facilities'] = collect($facilityTypes)->map(function($type) use ($data) {
            return [
                'title' => $data['settings']["facility_{$type}_title"] ?? ucfirst($type),
                'description' => $data['settings']["facility_{$type}_desc"] ?? '',
                'icon' => $data['settings']["facility_{$type}_icon"] ?? 'fa-building',
                'image' => $data['settings']["facility_{$type}_image"] ?? '',
            ];
        })->filter(function($facility) {
            return !empty($facility['title']);
        });

        return view('college.facilities', $data);
    }

    public function register()
    {
        $data = $this->getSharedData();
        return view('college.register', $data);
    }

    public function campusService()
    {
        $data = $this->getSharedData();
        return view('college.campus-service', $data);
    }

    public function studentDashboard()
    {
        $data = $this->getSharedData();
        
        // If logged in, get the user's registration
        if (auth()->check()) {
            $userId = auth()->id();
            $userEmail = auth()->user()->email;
            
            // First try to find by user_id, then by email
            $registration = Registration::where('user_id', $userId)->first();
            if (!$registration) {
                $registration = Registration::where('email', $userEmail)->first();
            }
            
            $data['userRegistration'] = $registration;

            // Link to Accountant: Get payment status
            if ($registration) {
                $data['totalInvoices'] = \App\Models\InvoiceRequest::where('registration_id', $registration->id)->count();
                $data['paidInvoices'] = \App\Models\InvoiceRequest::where('registration_id', $registration->id)->where('status', 'paid')->count();
                $data['pendingInvoices'] = \App\Models\InvoiceRequest::where('registration_id', $registration->id)->where('status', 'pending')->count();
            }

            // Link to Exam Officer: Get exam status
            if ($registration && $registration->course_id) {
                $currentExam = \App\Models\Exam::where('status', 'published')->latest()->first();
                if ($currentExam) {
                    $data['upcomingExamsCount'] = \App\Models\ExamSchedule::where('exam_id', $currentExam->id)
                        ->where('course_id', $registration->course_id)
                        ->where('exam_date', '>=', now())
                        ->count();
                }
            }
        }
        
        return view('college.student-dashboard', $data);
    }

    public function studentProfile()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        
        $registration = Registration::where('user_id', $userId)->first();
        if (!$registration) {
            $registration = Registration::where('email', $userEmail)->first();
        }
        
        if ($registration && $registration->course_id) {
            $registration->load('course.category');
        }
        
        $data['userRegistration'] = $registration;
        return view('college.student.profile', $data);
    }

    public function studentAcademic()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.academic', $data);
    }

    public function studentCourses()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.courses', $data);
    }

    public function studentAssignments()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.assignments', $data);
    }

    public function studentTimetable()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;

        // Auto-link registration if email matches but user_id is null
        $registrationByEmail = \App\Models\Registration::where('email', $userEmail)->whereNull('user_id')->first();
        if ($registrationByEmail) {
            $registrationByEmail->update(['user_id' => $userId]);
        }

        $registration = \App\Models\Registration::where('user_id', $userId)->whereNotNull('course_id')->first() 
            ?? \App\Models\Registration::where('email', $userEmail)->whereNotNull('course_id')->first()
            ?? \App\Models\Registration::where('user_id', $userId)->first()
            ?? \App\Models\Registration::where('email', $userEmail)->first();

        $data['userRegistration'] = $registration;
        $data['teachingSchedules'] = collect();
        $data['examSchedules'] = collect();
        $data['hasCourse'] = false;

        if ($registration && $registration->course_id) {
            $data['hasCourse'] = true;
            $data['teachingSchedules'] = \App\Models\TeachingSchedule::with(['course', 'subject', 'teacher'])
                ->where('course_id', $registration->course_id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
                ->groupBy('day_of_week');

            $currentExam = \App\Models\Exam::where('status', 'published')
                ->orderBy('created_at', 'desc')
                ->first();

            if ($currentExam) {
                $data['examSchedules'] = \App\Models\ExamSchedule::with(['exam', 'course', 'venue', 'invigilator'])
                    ->where('exam_id', $currentExam->id)
                    ->where('course_id', $registration->course_id)
                    ->orderBy('exam_date')
                    ->orderBy('start_time')
                    ->get();
            }
            
            $data['course'] = \App\Models\Course::find($registration->course_id);
        }

        return view('college.student.timetable', $data);
    }

    public function studentNotices()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.notices', $data);
    }

    public function studentFeesPayment()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        $data['invoiceRequests'] = collect();
        $data['paymentHistory'] = collect();
        
        if ($registration) {
            $data['invoiceRequests'] = InvoiceRequest::where('registration_id', $registration->id)
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Payment history (Same as Accountant sees)
            $data['paymentHistory'] = InvoiceRequest::where('registration_id', $registration->id)
                ->where('status', 'paid')
                ->orderBy('processed_at', 'desc')
                ->get();
        }
        
        return view('college.student.fees', $data);
    }

    public function requestInvoice(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:full_payment,other',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();

        if (!$registration) {
            return redirect()->back()->with('error', 'Registration not found.');
        }

        $academicYear = date('Y');
        
        // Ensure student has a well-organized student ID
        if (empty($registration->student_id)) {
            $studentId = 'STDVTC' . $academicYear . str_pad($registration->id, 4, '0', STR_PAD_LEFT);
            $registration->update(['student_id' => $studentId]);
        }
        
        // Generate two control numbers per student per year if not already assigned
        $feeControl = \App\Models\ControlNumber::firstOrCreate(
            [
                'academic_year' => $academicYear,
                'student_id' => $registration->id,
                'type' => 'tuition'
            ],
            [
                'number' => 'SDV-' . $academicYear . '-FEE-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(5)),
                'amount' => $request->amount,
                'payee_name' => $registration->first_name . ' ' . $registration->last_name,
                'status' => 'pending',
                'generated_by' => 1,
            ]
        );
        
        $otherControl = \App\Models\ControlNumber::firstOrCreate(
            [
                'academic_year' => $academicYear,
                'student_id' => $registration->id,
                'type' => 'other'
            ],
            [
                'number' => 'SDV-' . $academicYear . '-OTH-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(5)),
                'amount' => 0,
                'payee_name' => $registration->first_name . ' ' . $registration->last_name,
                'status' => 'pending',
                'generated_by' => 1,
            ]
        );

        InvoiceRequest::create([
            'registration_id' => $registration->id,
            'course_id' => $registration->course_id,
            'payment_type' => $request->payment_type,
            'amount' => $request->amount,
            'notes' => $request->notes,
            'status' => 'approved',
            'processed_at' => now(),
            'invoice_number' => 'INV-' . date('Ymd') . strtoupper(\Illuminate\Support\Str::random(4)),
            'control_number_fee' => $feeControl->number,
            'control_number_other' => $otherControl->number,
        ]);

        return redirect()->back()->with('success', 'Invoice created successfully. You can now download it.');
    }

    public function downloadInvoice(InvoiceRequest $invoice)
    {
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        
        if (!$registration || $invoice->registration_id != $registration->id) {
            abort(403, 'Unauthorized');
        }
        
        if ($invoice->status !== 'approved') {
            return redirect()->back()->with('error', 'Invoice not approved yet. Please wait for approval.');
        }
        
        return view('college.student.invoice-download', [
            'invoice' => $invoice,
            'registration' => $registration,
        ]);
    }

    public function studentResults()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.results', $data);
    }

    public function studentEvents()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;

        // Fetch announcements from Secretary and Examination Officer
        $data['announcements'] = \App\Models\Announcement::where('is_active', true)
            ->whereIn('sender_office', ['Secretary Office', 'Examination Office', 'Academic Office'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('college.student.events', $data);
    }

    public function studentMessages()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        
        $messages = collect();
        if ($registration) {
            $messages = \App\Models\AdmissionMessage::where('registration_id', $registration->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        $data['userRegistration'] = $registration;
        $data['messages'] = $messages;
        
        return view('college.student.messages', $data);
    }

    public function studentNotifications()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.notifications', $data);
    }

    public function studentDocuments()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.documents', $data);
    }

    public function studentExams()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        
        // Auto-link registration if email matches but user_id is null
        $registrationByEmail = \App\Models\Registration::where('email', $userEmail)->whereNull('user_id')->first();
        if ($registrationByEmail) {
            $registrationByEmail->update(['user_id' => $userId]);
        }

        $registration = \App\Models\Registration::where('user_id', $userId)->whereNotNull('course_id')->first() 
            ?? \App\Models\Registration::where('email', $userEmail)->whereNotNull('course_id')->first()
            ?? \App\Models\Registration::where('user_id', $userId)->first()
            ?? \App\Models\Registration::where('email', $userEmail)->first();

        $data['userRegistration'] = $registration;

        $data['examSchedules'] = collect();
        $data['fullTimetable'] = collect();
        $data['hasCourse'] = false;

        $currentExam = \App\Models\Exam::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->first();
        $data['currentExam'] = $currentExam;

        if ($currentExam) {
            // Whole Timetable (published by the examination officer)
            $data['fullTimetable'] = \App\Models\ExamSchedule::with(['exam', 'course.category', 'venue', 'invigilator'])
                ->where('exam_id', $currentExam->id)
                ->orderBy('exam_date')
                ->orderBy('start_time')
                ->get();

            if ($registration && $registration->course_id) {
                $data['hasCourse'] = true;
                // Personalized Timetable
                $data['examSchedules'] = $data['fullTimetable']->where('course_id', $registration->course_id);
            }
        }

        return view('college.student.exams', $data);
    }

    public function studentLibrary()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.library', $data);
    }

    public function studentSettings()
    {
        $data = $this->getSharedData();
        $userId = auth()->id();
        $userEmail = auth()->user()->email;
        $registration = Registration::where('user_id', $userId)->first() ?? Registration::where('email', $userEmail)->first();
        $data['userRegistration'] = $registration;
        return view('college.student.settings', $data);
    }

    public function international()
    {
        $data = $this->getSharedData();
        return view('college.international', $data);
    }
}
