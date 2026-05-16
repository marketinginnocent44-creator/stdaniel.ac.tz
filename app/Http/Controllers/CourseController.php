<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Display list of all courses
    public function index()
    {
        $courses = Course::with('category')
                        ->orderBy('order')
                        ->orderBy('name')
                        ->paginate(20);
        
        return view('staff.courses.index', compact('courses'));
    }

    // Show create form
    public function create()
    {
        $categories = \App\Models\Category::where('is_active', true)->orderBy('order')->get();
        return view('staff.courses.create', compact('categories'));
    }

    // Store new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses,code',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'duration' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                $image = $request->file('image');
                
                // Validate file was uploaded successfully
                if (!$image->isValid()) {
                    throw new \Exception('File upload failed. Error: ' . $image->getError());
                }
                
                $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $image->getClientOriginalName());
                $destinationPath = public_path('storage/images/courses');
                
                // Log for debugging
                \Log::info('Attempting image upload', [
                    'destination' => $destinationPath,
                    'filename' => $imageName,
                    'file_size' => $image->getSize(),
                    'mime_type' => $image->getMimeType()
                ]);
                
                // Create directory if it doesn't exist
                if (!file_exists($destinationPath)) {
                    if (!mkdir($destinationPath, 0755, true)) {
                        throw new \Exception('Failed to create directory: ' . $destinationPath);
                    }
                    \Log::info('Created directory: ' . $destinationPath);
                }
                
                // Verify directory is writable
                if (!is_writable($destinationPath)) {
                    throw new \Exception('Directory is not writable: ' . $destinationPath . '. Check permissions.');
                }
                
                // Move the file
                $image->move($destinationPath, $imageName);
                
                // Verify file was actually saved
                $fullPath = $destinationPath . '/' . $imageName;
                if (!file_exists($fullPath)) {
                    throw new \Exception('File was not saved to: ' . $fullPath);
                }
                
                $validated['image'] = 'images/courses/' . $imageName;
                
                \Log::info('Image uploaded successfully', [
                    'path' => $validated['image'],
                    'full_path' => $fullPath
                ]);
                
            } catch (\Exception $e) {
                \Log::error('Image upload failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['image' => 'Failed to upload image: ' . $e->getMessage()]);
            }
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['order'] = $validated['order'] ?? 0;

        Course::create($validated);

        return redirect()->route('staff.courses.index')
                        ->with('success', 'Course created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $course = Course::with('category')->findOrFail($id);
        $categories = \App\Models\Category::where('is_active', true)->orderBy('order')->get();
        return view('staff.courses.edit', compact('course', 'categories'));
    }

    // Update course
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses,code,' . $id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'duration' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                // Delete old image
                if ($course->image) {
                    $oldImagePath = public_path('storage/' . $course->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                        \Log::info('Deleted old image: ' . $oldImagePath);
                    }
                }
                
                $image = $request->file('image');
                
                // Validate file was uploaded successfully
                if (!$image->isValid()) {
                    throw new \Exception('File upload failed. Error: ' . $image->getError());
                }
                
                $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $image->getClientOriginalName());
                $destinationPath = public_path('storage/images/courses');
                
                // Create directory if it doesn't exist
                if (!file_exists($destinationPath)) {
                    if (!mkdir($destinationPath, 0755, true)) {
                        throw new \Exception('Failed to create directory: ' . $destinationPath);
                    }
                }
                
                // Verify directory is writable
                if (!is_writable($destinationPath)) {
                    throw new \Exception('Directory is not writable: ' . $destinationPath . '. Check permissions.');
                }
                
                // Move the file
                $image->move($destinationPath, $imageName);
                
                // Verify file was actually saved
                $fullPath = $destinationPath . '/' . $imageName;
                if (!file_exists($fullPath)) {
                    throw new \Exception('File was not saved to: ' . $fullPath);
                }
                
                $validated['image'] = 'images/courses/' . $imageName;
                
                \Log::info('Image uploaded successfully: ' . $validated['image']);
                
            } catch (\Exception $e) {
                \Log::error('Image upload failed: ' . $e->getMessage());
                
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['image' => 'Failed to upload image: ' . $e->getMessage()]);
            }
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['order'] = $validated['order'] ?? 0;

        $course->update($validated);

        return redirect()->route('staff.courses.index')
                        ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        // Delete image
        if ($course->image) {
            $imagePath = public_path('storage/' . $course->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $course->delete();

        return redirect()->route('staff.courses.index')
                        ->with('success', 'Course deleted successfully!');
    }

    // Toggle active status
    public function toggleStatus($id)
    {
        $course = Course::findOrFail($id);
        $course->is_active = !$course->is_active;
        $course->save();

        return back()->with('success', 'Course status updated!');
    }

    public function getSubjects($id)
    {
        $subjects = \App\Models\CourseSubject::where('course_id', $id)->where('is_active', true)->get();
        return response()->json($subjects);
    }
}
