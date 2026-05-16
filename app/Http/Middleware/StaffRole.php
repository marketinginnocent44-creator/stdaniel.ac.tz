<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->session()->has('staff_id')) {
            return redirect()->route('staff.login')->with('error', 'Please login first');
        }

        $staffRole = $request->session()->get('staff_role');
        
        if (!in_array($staffRole, $roles)) {
            return redirect()->route('staff.dashboard')->with('error', 'You do not have permission to access this resource');
        }

        return $next($request);
    }
}
