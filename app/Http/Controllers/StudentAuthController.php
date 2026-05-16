<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Setting;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class StudentAuthController extends Controller
{
    private function getSharedData()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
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

        $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';

        return compact('settings', 'coursesByCategory', 'windowStatus');
    }

    public function showAuth()
    {
        if (auth()->guard('web')->check()) {
            return redirect()->route('student.dashboard');
        }
        
        $data = $this->getSharedData();
        return view('college.student-auth', $data);
    }

    public function register(Request $request)
    {
        $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';
        if ($windowStatus !== 'open') {
            return redirect()->route('home')->with('error', 'Registration is currently closed.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('student.dashboard')->with('success', 'Account created successfully!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('student.dashboard'))->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
