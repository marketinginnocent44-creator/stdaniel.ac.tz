<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\ExamVenue;
use App\Models\ExamSchedule;
use App\Models\Staff;
use App\Models\TeachingSchedule;
use Illuminate\Http\Request;

class ExamManagementController extends Controller
{
    public function index()
    {
        $exams = Exam::orderBy('created_at', 'desc')->paginate(10);
        return view('staff.exam.manage.index', compact('exams'));
    }

    public function create()
    {
        return view('staff.exam.manage.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:test 1,test 2,semister exam,supprimentary examination',
            'academic_year' => 'required|string',
            'semester' => 'required|integer|min:1|max:2',
        ]);

        Exam::create($validated);

        return redirect()->route('staff.exam.manage')->with('success', 'Examination session created successfully');
    }

    public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        return view('staff.exam.manage.edit', compact('exam'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:test 1,test 2,semister exam,supprimentary examination',
            'academic_year' => 'required|string',
            'semester' => 'required|integer|min:1|max:2',
        ]);

        $exam = Exam::findOrFail($id);
        $exam->update($validated);

        return redirect()->route('staff.exam.manage')->with('success', 'Examination session updated successfully');
    }

    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);
        // Delete related schedules first
        ExamSchedule::where('exam_id', $exam->id)->delete();
        $exam->delete();

        return redirect()->route('staff.exam.manage')->with('success', 'Examination session and all related schedules deleted successfully');
    }

    public function publish($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['status' => 'published']);

        // Create Announcement
        \App\Models\Announcement::create([
            'message' => 'OFFICIAL: The Examination Timetable for ' . $exam->name . ' (' . $exam->academic_year . ') has been officially published.',
            'event_date' => now(),
            'sender_office' => 'Examination Office',
            'link' => route('college.examination'),
            'link_text' => 'View Full Timetable',
            'is_active' => true
        ]);

        return redirect()->back()->with('success', 'Examination session published and announcement posted successfully');
    }

    public function cancel($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Examination session cancelled successfully');
    }

    public function timetable()
    {
        $exams = Exam::withCount('schedules')
            ->orderBy('created_at', 'desc')
            ->get();

        $currentExam = Exam::whereIn('status', ['draft', 'published'])
            ->orderBy('created_at', 'desc')
            ->first();

        $currentSchedules = [];
        if ($currentExam) {
            $currentSchedules = ExamSchedule::with(['exam', 'course', 'subject', 'venue', 'invigilator'])
                ->where('exam_id', $currentExam->id)
                ->orderBy('exam_date', 'asc')
                ->paginate(20);
        }

        $allSchedules = ExamSchedule::with(['exam', 'course', 'subject', 'venue', 'invigilator'])
            ->orderBy('exam_date', 'desc')
            ->paginate(20);

        return view('staff.exam.manage.timetable', compact('exams', 'currentExam', 'currentSchedules', 'allSchedules'));
    }

    public function createSchedule()
    {
        $exams = Exam::whereIn('status', ['draft', 'published'])->get();
        $coursesByCategory = Course::with('category')
            ->where('is_active', true)
            ->get()
            ->groupBy(function($course) {
                return $course->category->name ?? 'Other';
            });
        $venues = ExamVenue::all();
        $staff = Staff::all();
        $allSchedules = ExamSchedule::with(['exam', 'course', 'subject', 'venue', 'invigilator'])
            ->orderBy('exam_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();
        return view('staff.exam.manage.create-schedule', compact('exams', 'coursesByCategory', 'venues', 'staff', 'allSchedules'));
    }

    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'course_id' => 'required|exists:courses,id',
            'subject_id' => 'nullable|exists:course_subjects,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'venue_id' => 'required|exists:exam_venues,id',
            'invigilator_id' => 'required|exists:staff,id',
        ]);

        ExamSchedule::create($validated);

        return redirect()->route('staff.exam.timetable')->with('success', 'Exam scheduled successfully');
    }

    public function editSchedule($id)
    {
        $schedule = ExamSchedule::with(['exam', 'course', 'subject', 'venue', 'invigilator'])->findOrFail($id);
        $exams = Exam::whereIn('status', ['draft', 'published'])->get();
        $coursesByCategory = Course::with('category')
            ->where('is_active', true)
            ->get()
            ->groupBy(function($course) {
                return $course->category->name ?? 'Other';
            });
        $venues = ExamVenue::all();
        $staff = Staff::all();
        $allSchedules = ExamSchedule::with(['exam', 'course', 'subject', 'venue', 'invigilator'])
            ->orderBy('exam_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();
        return view('staff.exam.manage.create-schedule', compact('schedule', 'exams', 'coursesByCategory', 'venues', 'staff', 'allSchedules'));
    }

    public function updateSchedule(Request $request, $id)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'course_id' => 'required|exists:courses,id',
            'subject_id' => 'nullable|exists:course_subjects,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'venue_id' => 'required|exists:exam_venues,id',
            'invigilator_id' => 'required|exists:staff,id',
        ]);

        $schedule = ExamSchedule::findOrFail($id);
        $schedule->update($validated);

        return redirect()->route('staff.exam.timetable')->with('success', 'Exam schedule updated successfully');
    }

    public function deleteSchedule($id)
    {
        $schedule = ExamSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('staff.exam.timetable')->with('success', 'Exam schedule deleted successfully');
    }

    public function venues()
    {
        $venues = ExamVenue::all();
        return view('staff.exam.manage.venues', compact('venues'));
    }

    public function storeVenue(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        ExamVenue::create($validated);

        return redirect()->route('staff.exam.venues')->with('success', 'Venue added successfully');
    }

    public function teachingTimetable()
    {
        $schedules = TeachingSchedule::with(['course', 'subject', 'teacher'])
            ->get()
            ->groupBy(function($item) {
                return $item->course->name ?? 'Unassigned Course';
            });
            
        $batches = \App\Models\Batch::where('is_active', true)->get();
        $academicYears = \App\Models\Batch::distinct()->pluck('academic_year');
            
        return view('staff.exam.teaching.index', compact('schedules', 'batches', 'academicYears'));
    }

    public function createTeachingSchedule()
    {
        $courses = Course::where('is_active', true)->orderBy('name')->get();
        $staff = Staff::where('role', 'teacher')->orWhere('role', 'admin')->get(); // Adjust role as needed
        return view('staff.exam.teaching.create', compact('courses', 'staff'));
    }

    public function storeTeachingSchedule(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'subject_id' => 'nullable|exists:course_subjects,id',
            'staff_id' => 'required|exists:staff,id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'venue' => 'nullable|string',
        ]);

        TeachingSchedule::create($validated);

        return redirect()->route('staff.exam.teaching.timetable')->with('success', 'Teaching schedule created successfully');
    }

    public function autoGenerateExams(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'start_date' => 'required|date',
        ]);

        $examSession = Exam::findOrFail($request->exam_id);
        $courses = Course::where('is_active', true)->get();
        $venues = ExamVenue::all();
        $staff = Staff::all();

        if ($venues->isEmpty() || $staff->isEmpty()) {
            return redirect()->back()->with('error', 'Insufficient venues or staff to auto-generate timetable.');
        }

        $currentDate = \Carbon\Carbon::parse($request->start_date);
        $slots = [
            ['start' => '08:30', 'end' => '11:30'],
            ['start' => '13:30', 'end' => '16:30']
        ];

        $courseIndex = 0;
        $totalCourses = $courses->count();
        $dayCount = 0;

        while ($courseIndex < $totalCourses && $dayCount < 5) {
            // Skip Sundays
            if ($currentDate->isSunday()) {
                $currentDate->addDay();
                continue;
            }

            foreach ($slots as $slot) {
                foreach ($venues as $venue) {
                    if ($courseIndex >= $totalCourses) break 2;

                    $course = $courses[$courseIndex];
                    $invigilator = $staff[$courseIndex % $staff->count()];

                    // Check for conflicts (Venue/Invigilator at same time)
                    $conflict = ExamSchedule::where('exam_date', $currentDate->toDateString())
                        ->where('start_time', $slot['start'])
                        ->where(function($q) use ($venue, $invigilator) {
                            $q->where('venue_id', $venue->id)
                              ->orWhere('invigilator_id', $invigilator->id);
                        })->exists();

                    if (!$conflict) {
                        ExamSchedule::create([
                            'exam_id' => $examSession->id,
                            'course_id' => $course->id,
                            'exam_date' => $currentDate->toDateString(),
                            'start_time' => $slot['start'],
                            'end_time' => $slot['end'],
                            'venue_id' => $venue->id,
                            'invigilator_id' => $invigilator->id,
                            'status' => 'scheduled'
                        ]);
                        $courseIndex++;
                    }
                }
            }
            $currentDate->addDay();
            $dayCount++;
        }

        if ($courseIndex < $totalCourses) {
            $remaining = $totalCourses - $courseIndex;
            return redirect()->back()->with('warning', "Timetable generated for 5 days. However, $remaining courses could not be scheduled within this period due to slot limitations.");
        }

        return redirect()->back()->with('success', 'Examination timetable auto-generated successfully.');
    }

    public function autoGenerateTeaching(Request $request)
    {
        $request->validate([
            'academic_year' => 'required|string',
            'intake_number' => 'required|in:1,2',
        ]);

        $academicYear = $request->academic_year;
        $intakeNumber = $request->intake_number;

        $courses = Course::with('category')->where('is_active', true)->get();
        $staff = Staff::where('role', 'teacher')->get();
        
        // Defined specific venues as per request
        $classroomVenues = ['Class Room 1', 'Class Room 2', 'Class Room 3'];
        $labVenue = 'Computer Lab';
        $workshopVenue = 'Workshop';
        $libraryVenue = 'Library';

        if ($courses->isEmpty() || $staff->isEmpty()) {
            return redirect()->back()->with('error', 'Insufficient data (courses or teachers) to generate teaching timetable.');
        }

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $slots = [
            ['start' => '08:00', 'end' => '10:00'],
            ['start' => '10:30', 'end' => '12:30'],
            ['start' => '14:00', 'end' => '16:00']
        ];

        // Clear existing to avoid mess
        TeachingSchedule::query()->delete();

        // Collect all possible generic classroom slots
        $allPossibleClassSlots = [];
        foreach ($days as $day) {
            foreach ($slots as $slot) {
                foreach ($classroomVenues as $venueName) {
                    $allPossibleClassSlots[] = [
                        'day' => $day,
                        'slot' => $slot,
                        'venue' => $venueName
                    ];
                }
            }
        }
        shuffle($allPossibleClassSlots);
        $classSlotIndex = 0;

        // Special venues slots (simplified, assuming one lab/workshop/library can hold one course at a time)
        // We'll just assign them to available days/slots randomly
        $allPossibleSpecialSlots = [];
        foreach ($days as $day) {
            foreach ($slots as $slot) {
                $allPossibleSpecialSlots[] = ['day' => $day, 'slot' => $slot];
            }
        }
        shuffle($allPossibleSpecialSlots);
        
        $labSlotIndex = 0;
        $workshopSlotIndex = 0;
        $librarySlotIndex = 0;

        foreach ($courses as $index => $course) {
            // 1. Normal Classes (2 sessions)
            for ($i = 0; $i < 2; $i++) {
                if ($classSlotIndex < count($allPossibleClassSlots)) {
                    $alloc = $allPossibleClassSlots[$classSlotIndex++];
                    $teacher = $staff[($index + $i) % $staff->count()];
                    
                    TeachingSchedule::create([
                        'course_id' => $course->id,
                        'staff_id' => $teacher->id,
                        'day_of_week' => $alloc['day'],
                        'start_time' => $alloc['slot']['start'],
                        'end_time' => $alloc['slot']['end'],
                        'venue' => $alloc['venue'],
                    ]);
                }
            }
            
            // 2. Library Session
            if ($librarySlotIndex < count($allPossibleSpecialSlots)) {
                $alloc = $allPossibleSpecialSlots[$librarySlotIndex++];
                TeachingSchedule::create([
                    'course_id' => $course->id,
                    'staff_id' => $staff[$index % $staff->count()]->id,
                    'day_of_week' => $alloc['day'],
                    'start_time' => $alloc['slot']['start'],
                    'end_time' => $alloc['slot']['end'],
                    'venue' => $libraryVenue,
                ]);
            }

            $catName = strtolower($course->category->name ?? '');
            
            // 3. Computer Session
            if (str_contains($catName, 'computer') || str_contains($catName, 'printing') || str_contains($catName, 'graphics')) {
                if ($labSlotIndex < count($allPossibleSpecialSlots)) {
                    $alloc = $allPossibleSpecialSlots[$labSlotIndex++];
                    TeachingSchedule::create([
                        'course_id' => $course->id,
                        'staff_id' => $staff[($index + 1) % $staff->count()]->id,
                        'day_of_week' => $alloc['day'],
                        'start_time' => $alloc['slot']['start'],
                        'end_time' => $alloc['slot']['end'],
                        'venue' => $labVenue,
                    ]);
                }
            }

            // 4. Workshop Session
            if (str_contains($catName, 'engineering') || str_contains($catName, 'automotive') || str_contains($catName, 'electronics') || str_contains($catName, 'production') || str_contains($catName, 'crafts')) {
                if ($workshopSlotIndex < count($allPossibleSpecialSlots)) {
                    $alloc = $allPossibleSpecialSlots[$workshopSlotIndex++];
                    TeachingSchedule::create([
                        'course_id' => $course->id,
                        'staff_id' => $staff[($index + 2) % $staff->count()]->id,
                        'day_of_week' => $alloc['day'],
                        'start_time' => $alloc['slot']['start'],
                        'end_time' => $alloc['slot']['end'],
                        'venue' => $workshopVenue,
                    ]);
                }
            }
        }


        // Create Automatic Announcement
        \App\Models\Announcement::create([
            'message' => "The Weekly Teaching Timetable (Mon-Fri) for Intake {$intakeNumber} ({$academicYear}) has been released. It includes mandatory Library, Computer Lab, and Workshop sessions.",
            'event_date' => now(),
            'sender_office' => 'Academic Office',
            'link' => route('student.timetable'),
            'link_text' => 'Check My Schedule',
            'is_active' => true
        ]);

        return redirect()->back()->with('success', 'Teaching timetable auto-generated for Monday to Friday. Specialized sessions (Library/Computer/Workshop) have been allocated based on course requirements.');
    }

    public function editTeachingSchedule($id)
    {
        $schedule = TeachingSchedule::findOrFail($id);
        $courses = Course::where('is_active', true)->orderBy('name')->get();
        $staff = Staff::where('role', 'teacher')->orWhere('role', 'admin')->get();
        return view('staff.exam.teaching.edit', compact('schedule', 'courses', 'staff'));
    }

    public function updateTeachingSchedule(Request $request, $id)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'subject_id' => 'nullable|exists:course_subjects,id',
            'staff_id' => 'required|exists:staff,id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'venue' => 'nullable|string',
        ]);

        $schedule = TeachingSchedule::findOrFail($id);
        $schedule->update($validated);

        return redirect()->route('staff.exam.teaching.timetable')->with('success', 'Teaching schedule updated successfully');
    }

    public function deleteTeachingSchedule($id)
    {
        $schedule = TeachingSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->back()->with('success', 'Teaching schedule deleted successfully');
    }

    public function clearTimetable($exam_id)
    {
        ExamSchedule::where('exam_id', $exam_id)->delete();
        return redirect()->back()->with('success', 'Examination timetable cleared successfully');
    }

    public function clearTeachingTimetable()
    {
        TeachingSchedule::query()->delete();
        return redirect()->back()->with('success', 'Teaching timetable cleared successfully');
    }
}
