<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffMessage;
use Illuminate\Http\Request;

class StaffMailController extends Controller
{
    public function index()
    {
        $staffId = session('staff_id');
        if (!$staffId) return redirect()->route('staff.login');

        $inbox = StaffMessage::with('sender')
            ->where('receiver_id', $staffId)
            ->orderBy('created_at', 'desc')
            ->get();

        $outbox = StaffMessage::with('receiver')
            ->where('sender_id', $staffId)
            ->orderBy('created_at', 'desc')
            ->get();

        $staffList = Staff::where('id', '!=', $staffId)->where('is_active', true)->get();

        return view('staff.mail.index', compact('inbox', 'outbox', 'staffList'));
    }

    public function store(Request $request)
    {
        $senderId = session('staff_id');
        if (!$senderId) return response()->json(['error' => 'Unauthorized'], 401);

        $request->validate([
            'receiver_id' => 'required|exists:staff,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string'
        ]);

        StaffMessage::create([
            'sender_id' => $senderId,
            'receiver_id' => $request->receiver_id,
            'subject' => $request->subject,
            'body' => $request->body,
            'is_read' => false
        ]);

        return redirect()->back()->with('success', 'Message sent successfully.');
    }

    public function markAsRead($id)
    {
        $staffId = session('staff_id');
        $message = StaffMessage::where('id', $id)->where('receiver_id', $staffId)->first();
        
        if ($message) {
            $message->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function delete($id)
    {
        $staffId = session('staff_id');
        $message = StaffMessage::where('id', $id)
            ->where(function($query) use ($staffId) {
                $query->where('sender_id', $staffId)
                      ->orWhere('receiver_id', $staffId);
            })->first();

        if ($message) {
            $message->delete();
        }

        return redirect()->back()->with('success', 'Message deleted.');
    }
}
