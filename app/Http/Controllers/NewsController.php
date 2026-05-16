<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    // Display list of all news
    public function index()
    {
        $news = News::orderBy('published_at', 'desc')
                    ->orderBy('order')
                    ->paginate(20);
        
        return view('staff.news.index', compact('news'));
    }

    // Show create form
    public function create()
    {
        return view('staff.news.create');
    }

    // Store new news
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'document' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
            'document_name' => 'nullable|string|max:255',
            'published_at' => 'required|date',
            'expires_at' => 'nullable|date|after:published_at',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                $image = $request->file('image');
                
                if (!$image->isValid()) {
                    throw new \Exception('File upload failed. Error: ' . $image->getError());
                }
                
                $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $image->getClientOriginalName());
                $destinationPath = public_path('storage/images/news');
                
                if (!file_exists($destinationPath)) {
                    if (!mkdir($destinationPath, 0755, true)) {
                        throw new \Exception('Failed to create directory: ' . $destinationPath);
                    }
                }
                
                if (!is_writable($destinationPath)) {
                    throw new \Exception('Directory is not writable: ' . $destinationPath);
                }
                
                $image->move($destinationPath, $imageName);
                
                if (!file_exists($destinationPath . '/' . $imageName)) {
                    throw new \Exception('File was not saved');
                }
                
                $validated['image'] = 'images/news/' . $imageName;
                \Log::info('News image uploaded: ' . $validated['image']);
                
            } catch (\Exception $e) {
                \Log::error('News image upload failed: ' . $e->getMessage());
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['image' => 'Failed to upload image: ' . $e->getMessage()]);
            }
        }

        // Handle document upload
        if ($request->hasFile('document')) {
            try {
                $document = $request->file('document');
                
                if (!$document->isValid()) {
                    throw new \Exception('Document upload failed. Error: ' . $document->getError());
                }
                
                $documentName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $document->getClientOriginalName());
                $destinationPath = public_path('storage/documents/news');
                
                if (!file_exists($destinationPath)) {
                    if (!mkdir($destinationPath, 0755, true)) {
                        throw new \Exception('Failed to create directory: ' . $destinationPath);
                    }
                }
                
                if (!is_writable($destinationPath)) {
                    throw new \Exception('Directory is not writable: ' . $destinationPath);
                }
                
                $document->move($destinationPath, $documentName);
                
                if (!file_exists($destinationPath . '/' . $documentName)) {
                    throw new \Exception('Document was not saved');
                }
                
                $validated['document'] = 'documents/news/' . $documentName;
                
                if (empty($validated['document_name'])) {
                    $validated['document_name'] = $document->getClientOriginalName();
                }
                
                \Log::info('News document uploaded: ' . $validated['document']);
                
            } catch (\Exception $e) {
                \Log::error('News document upload failed: ' . $e->getMessage());
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['document' => 'Failed to upload document: ' . $e->getMessage()]);
            }
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['order'] = $validated['order'] ?? 0;

        News::create($validated);

        return redirect()->route('staff.news.index')->with('success', 'News created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('staff.news.edit', compact('news'));
    }

    // Update news
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'document' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
            'document_name' => 'nullable|string|max:255',
            'published_at' => 'required|date',
            'expires_at' => 'nullable|date|after:published_at',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                // Delete old image if exists
                if ($news->image) {
                    $oldImagePath = public_path('storage/' . $news->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $destinationPath = public_path('storage/images/news');
                
                // Create directory if it doesn't exist
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                
                // Move the file
                $image->move($destinationPath, $imageName);
                $validated['image'] = 'images/news/' . $imageName;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['image' => 'Failed to upload image: ' . $e->getMessage()]);
            }
        }

        // Handle document upload
        if ($request->hasFile('document')) {
            try {
                // Delete old document if exists
                if ($news->document) {
                    $oldDocPath = public_path('storage/' . $news->document);
                    if (file_exists($oldDocPath)) {
                        unlink($oldDocPath);
                    }
                }
                
                $document = $request->file('document');
                $documentName = time() . '_' . $document->getClientOriginalName();
                $destinationPath = public_path('storage/documents/news');
                
                // Create directory if it doesn't exist
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                
                // Move the file
                $document->move($destinationPath, $documentName);
                $validated['document'] = 'documents/news/' . $documentName;
                
                // Use custom name or original filename
                if (empty($validated['document_name'])) {
                    $validated['document_name'] = $document->getClientOriginalName();
                }
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['document' => 'Failed to upload document: ' . $e->getMessage()]);
            }
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['order'] = $validated['order'] ?? 0;

        $news->update($validated);

        return redirect()->route('staff.news.index')->with('success', 'News updated successfully!');
    }

    // Delete news
    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Delete associated files
        if ($news->image) {
            $imagePath = public_path('storage/' . $news->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        if ($news->document) {
            $docPath = public_path('storage/' . $news->document);
            if (file_exists($docPath)) {
                unlink($docPath);
            }
        }

        $news->delete();

        return redirect()->route('staff.news.index')->with('success', 'News deleted successfully!');
    }

    // Toggle active status
    public function toggleStatus($id)
    {
        $news = News::findOrFail($id);
        $news->is_active = !$news->is_active;
        $news->save();

        return response()->json([
            'success' => true,
            'is_active' => $news->is_active
        ]);
    }
}
