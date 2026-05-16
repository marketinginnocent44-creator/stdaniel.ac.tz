<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Setting;
use App\Models\Course;
use App\Models\News;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        // Get all settings from database
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // Get active courses with their categories
        $courses = Course::with('category')
            ->whereNotNull('category_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
        
        $allCourses = $courses->map(function($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'category' => $course->category ? ['name' => $course->category->name] : null
            ];
        });
        
        // Group courses by category name (keeping category object accessible)
        $coursesByCategory = $courses->filter(function($course) {
            return $course->category !== null && is_object($course->category) && $course->category->is_active;
        })->groupBy(function($course) {
            return $course->category->id; // Group by ID first
        })->map(function($groupedCourses) {
            // Re-key by category name for blade template
            return $groupedCourses;
        })->mapWithKeys(function($groupedCourses) {
            // Use category name as key
            $categoryName = $groupedCourses->first()->category->name;
            return [$categoryName => $groupedCourses];
        });
        
        // Prepare facilities data from settings
        $facilityTypes = ['library', 'lab', 'sports', 'cafeteria', 'hostel', 'auditorium'];
        $facilities = collect($facilityTypes)->map(function($type) use ($settings) {
            return [
                'title' => $settings["facility_{$type}_title"] ?? ucfirst($type),
                'description' => $settings["facility_{$type}_desc"] ?? '',
                'icon' => $settings["facility_{$type}_icon"] ?? 'fa-building',
                'image' => $settings["facility_{$type}_image"] ?? '',
            ];
        })->filter(function($facility) {
            // Only show facilities that have a title
            return !empty($facility['title']);
        });
        
        // Get registration window status
        $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';
        
        return view('college.home', compact('settings', 'courses', 'coursesByCategory', 'facilities', 'news', 'allCourses', 'windowStatus'));
    }

    public function printForm(Registration $registration = null)
    {
        $courses = Course::with('category')
            ->where('is_active', true)
            ->whereNotNull('category_id')
            ->orderBy('order')
            ->get();
            
        $coursesByCategory = $courses->filter(function($course) {
            return $course->category != null;
        })->groupBy(function($course) {
            return $course->category->name ?? 'Other';
        });

        return view('college.print-registration', compact('coursesByCategory', 'registration'));
    }

    public function store(Request $request)
    {
        // Check if registration window is open
        $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';
        if ($windowStatus !== 'open') {
            return response()->json([
                'success' => false,
                'message' => 'The registration window is currently closed. Applications are not being accepted at this time.'
            ], 403);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female',
            'address' => 'nullable|string',
            'residential_area' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'program' => 'required|string|max:255',
            'course_id' => 'nullable|exists:courses,id',
            'previous_education' => 'required|string',
            'sponsor' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'parent_name' => 'required|string|max:255',
            'parent_residential_area' => 'nullable|string|max:255',
            'parent_phone' => 'required|string|max:255',
            'health_persistence_matter' => 'required|boolean',
            'health_explanation' => 'nullable|string',
            'has_disability' => 'required|boolean',
            'disability_type' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
            'documents' => 'required|array',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->course_id) {
            $course = Course::find($request->course_id);
            $validated['course_name'] = $course ? $course->name : null;
        }

        $validated['user_id'] = auth()->id();

        $registration = Registration::create($validated);

        // Handle Documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $type => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('registration_docs/' . $registration->id, 'public');
                    \App\Models\RegistrationDocument::create([
                        'registration_id' => $registration->id,
                        'document_type' => $type,
                        'file_path' => $path,
                        'status' => 'pending'
                    ]);

                    // Use passport photo as profile photo
                    if ($type === 'passport_photo') {
                        $registration->profile_photo = $path;
                        $registration->save();
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration submitted successfully! You can now download your completed form below.',
            'download_url' => route('registration.download', $registration->id)
        ]);
    }
}
