<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffAuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        // Redirect if already logged in
        if (session()->has('staff_id')) {
            $role = session('staff_role');
            if ($role === 'secretary') {
                return redirect()->route('staff.secretary.dashboard');
            }
            if ($role === 'accountant') {
                return redirect()->route('staff.accountant.dashboard');
            }
            if ($role === 'chancellor') {
                return redirect()->route('staff.chancellor.dashboard');
            }
            return redirect()->route('staff.dashboard');
        }
        
        return view('staff.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|ends_with:@stdaniel.ac.tz',
            'password' => 'required|min:6',
        ], [
            'email.ends_with' => 'Access Denied. You must log in using an official college email address (@stdaniel.ac.tz).'
        ]);

        $staff = Staff::where('email', $request->email)->first();

        if (!$staff) {
            return back()->with('error', 'Invalid credentials')->withInput();
        }

        if (!$staff->is_active) {
            return back()->with('error', 'Your account has been deactivated')->withInput();
        }

        if (!Hash::check($request->password, $staff->password)) {
            return back()->with('error', 'Invalid credentials')->withInput();
        }

        // Store staff info in session
        session([
            'staff_id' => $staff->id,
            'staff_name' => $staff->name,
            'staff_email' => $staff->email,
            'staff_role' => $staff->role,
        ]);

        if ($staff->role === 'secretary') {
            return redirect()->route('staff.secretary.dashboard')->with('success', 'Welcome back, ' . $staff->name);
        }

        if ($staff->role === 'accountant') {
            return redirect()->route('staff.accountant.dashboard')->with('success', 'Welcome back, ' . $staff->name);
        }

        if ($staff->role === 'chancellor') {
            return redirect()->route('staff.chancellor.dashboard')->with('success', 'Welcome back, ' . $staff->name);
        }

        return redirect()->route('staff.dashboard')->with('success', 'Welcome back, ' . $staff->name);
    }

    // Handle logout
    public function logout()
    {
        session()->forget(['staff_id', 'staff_name', 'staff_email', 'staff_role']);
        return redirect()->route('staff.login')->with('success', 'Logged out successfully');
    }

    // Show dashboard
    public function dashboard()
    {
        return view('staff.dashboard');
    }
}
