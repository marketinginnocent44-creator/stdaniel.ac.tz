<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    // Show all settings grouped
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('order')->get()->groupBy('group');
        return view('staff.settings.index', compact('settings'));
    }

    // Show edit form for a specific group
    public function edit($group)
    {
        $settings = Setting::where('group', $group)->orderBy('order')->get();
        return view('staff.settings.edit', compact('settings', 'group'));
    }

    // Update settings
    public function update(Request $request, $group)
    {
        $settings = Setting::where('group', $group)->get();

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile($setting->key)) {
                    try {
                        $file = $request->file($setting->key);
                        
                        if (!$file->isValid()) {
                            throw new \Exception('File upload failed. Error: ' . $file->getError());
                        }
                        
                        // Delete old image if exists
                        if ($setting->value) {
                            $oldImagePath = public_path('storage/' . $setting->value);
                            if (file_exists($oldImagePath)) {
                                unlink($oldImagePath);
                            }
                        }
                        
                        $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                        $destinationPath = public_path('storage/images');
                        
                        if (!file_exists($destinationPath)) {
                            if (!mkdir($destinationPath, 0755, true)) {
                                throw new \Exception('Failed to create directory: ' . $destinationPath);
                            }
                        }
                        
                        if (!is_writable($destinationPath)) {
                            throw new \Exception('Directory is not writable: ' . $destinationPath);
                        }
                        
                        $file->move($destinationPath, $imageName);
                        
                        if (!file_exists($destinationPath . '/' . $imageName)) {
                            throw new \Exception('File was not saved');
                        }
                        
                        $setting->value = 'images/' . $imageName;
                        $setting->save();
                        
                        \Log::info('Setting image uploaded: ' . $setting->value);
                        
                    } catch (\Exception $e) {
                        \Log::error('Setting image upload failed: ' . $e->getMessage());
                        return redirect()->back()
                            ->withErrors([$setting->key => 'Failed to upload image: ' . $e->getMessage()]);
                    }
                }
            } else {
                // Handle text inputs
                if ($request->has($setting->key)) {
                    $setting->value = $request->input($setting->key);
                    $setting->save();
                }
            }
        }

        return redirect()->route('staff.settings.index')->with('success', ucfirst($group) . ' settings updated successfully');
    }

    // Create new setting
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|unique:settings,key',
            'label' => 'required',
            'type' => 'required',
            'group' => 'required',
        ]);

        Setting::create($request->all());

        return redirect()->route('staff.settings.index')->with('success', 'Setting created successfully');
    }

    // Delete setting
    public function destroy($id)
    {
        $setting = Setting::findOrFail($id);
        
        // Delete image file if it's an image setting
        if ($setting->type === 'image' && $setting->value) {
            $imagePath = public_path('storage/' . $setting->value);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        $setting->delete();

        return redirect()->route('staff.settings.index')->with('success', 'Setting deleted successfully');
    }
}
