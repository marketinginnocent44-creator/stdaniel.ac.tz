@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    
    .message-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .message-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .message-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
    .sender-name { font-weight: 700; color: #1e3a5f; }
    .message-date { color: #64748b; font-size: 0.85rem; }
    .message-content { color: #334155; font-size: 0.95rem; line-height: 1.6; white-space: pre-line; }
    .message-card.staff-reply { background: #eff6ff; border-left: 4px solid #2563eb; }
    .message-card.student-msg { background: #ffffff; border-left: 4px solid #94a3b8; }
    
    .compose-section {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        margin-bottom: 32px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: #1e3a5f;
        margin-bottom: 8px;
    }
    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        outline: none;
        transition: border-color 0.2s;
    }
    .form-control:focus {
        border-color: #2563eb;
    }
    .submit-btn {
        background: #2563eb;
        color: #fff;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
        margin-top: 12px;
    }
    .submit-btn:hover {
        background: #1d4ed8;
    }
    .badge {
        font-size: 0.75rem;
        padding: 2px 8px;
        border-radius: 9999px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-staff { background: #dbeafe; color: #1e40af; }
    .badge-you { background: #f1f5f9; color: #475569; }
</style>

<div class="section-header">
    <h2><i class="fas fa-comments" style="margin-right: 10px; color: #2563eb;"></i>Open Query</h2>
    <p>Send messages to the Admissions Office regarding registrations or other college issues.</p>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 12px; margin-bottom: 24px; border: 1px solid #bbf7d0;">
        {{ session('success') }}
    </div>
@endif

@if($userRegistration)
    <div class="compose-section">
        <h3 style="margin-top: 0; margin-bottom: 16px; color: #1e3a5f; font-size: 1.1rem;">New Query / Message</h3>
        <form action="{{ route('student.messages.store', $userRegistration->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea name="message" id="message" rows="4" class="form-control" placeholder="Describe your problem or inquiry here..." required></textarea>
            </div>
            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane" style="margin-right: 8px;"></i> Send to Admission Office
            </button>
        </form>
    </div>
@else
    <div style="background: #fef2f2; color: #991b1b; padding: 20px; border-radius: 12px; border: 1px solid #fecaca; margin-bottom: 24px;">
        <p style="margin: 0; font-weight: 600;">You need an active registration to send messages to the Admissions Office.</p>
    </div>
@endif

<div class="messages-list">
    @forelse($messages as $message)
        <div class="message-card {{ $message->sender_type == 'staff' ? 'staff-reply' : 'student-msg' }}">
            <div class="message-header">
                <div>
                    <span class="sender-name">
                        @if($message->sender_type == 'staff')
                            Admission Office
                        @else
                            You
                        @endif
                    </span>
                    <span class="badge {{ $message->sender_type == 'staff' ? 'badge-staff' : 'badge-you' }}" style="margin-left: 8px;">
                        {{ $message->sender_type == 'staff' ? 'Staff' : 'Student' }}
                    </span>
                </div>
                <span class="message-date">{{ $message->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="message-content">
                {{ $message->message }}
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 60px 20px; color: #94a3b8; background: #f8fafc; border-radius: 16px; border: 2px dashed #e2e8f0;">
            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3;"></i>
            <p style="font-weight: 600; margin-bottom: 4px;">No messages yet</p>
            <p style="font-size: 0.9rem; margin: 0;">Start a conversation with the Admissions Office above.</p>
        </div>
    @endforelse
</div>
@endsection