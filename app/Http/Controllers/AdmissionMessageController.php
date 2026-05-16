<?php

namespace App\Http\Controllers;

use App\Models\AdmissionMessage;
use App\Models\Registration;
use Illuminate\Http\Request;

class AdmissionMessageController extends Controller
{
    public function storeStaff(Request $request, $registrationId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'assigned_office' => 'nullable|string',
        ]);

        AdmissionMessage::create([
            'registration_id' => $registrationId,
            'sender_type' => 'staff',
            'sender_id' => session('staff_id'),
            'message' => $request->message,
            'is_read' => false,
            'assigned_office' => $request->assigned_office,
        ]);
        
        // Also update all previous messages from the student to be assigned to this office if it's a referral
        if ($request->assigned_office) {
            AdmissionMessage::where('registration_id', $registrationId)
                ->where('sender_type', 'student')
                ->update(['assigned_office' => $request->assigned_office]);
        }

        // Mark all messages from the student to this office as read
        AdmissionMessage::where('registration_id', $registrationId)
            ->where('assigned_office', session('staff_role'))
            ->update(['is_read' => true]);

        return back()->with('success', 'Message sent' . ($request->assigned_office ? " and referred to {$request->assigned_office}" : "") . '.');
    }

    public function storeStudent(Request $request, $registrationId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $registration = Registration::findOrFail($registrationId);
        
        // Ensure student can only message their own registration
        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        AdmissionMessage::create([
            'registration_id' => $registrationId,
            'sender_type' => 'student',
            'sender_id' => auth()->id(),
            'message' => $request->message,
            'is_read' => false,
        ]);

        return back()->with('success', 'Message sent to Admission Office.');
    }
}
