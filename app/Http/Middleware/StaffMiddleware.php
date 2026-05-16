<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('staff_id')) {
            return redirect()->route('staff.login')->with('error', 'Please login to access this page');
        }

        // Check if staff is active
        $staff = \App\Models\Staff::find(session('staff_id'));
        if (!$staff || !$staff->is_active) {
            session()->forget('staff_id');
            return redirect()->route('staff.login')->with('error', 'Your account is inactive');
        }

        return $next($request);
    }
}
