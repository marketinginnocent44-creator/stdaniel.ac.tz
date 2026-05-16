@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    .event-card {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }
    .event-date {
        background: #2563eb;
        color: #fff;
        padding: 10px 15px;
        border-radius: 10px;
        text-align: center;
        display: inline-block;
    }
    .event-date-day { font-size: 1.5rem; font-weight: 800; display: block; }
    .event-date-month { font-size: 0.8rem; text-transform: uppercase; }
    .event-info { display: inline-block; vertical-align: middle; margin-left: 15px; }
    .event-title { font-size: 1.1rem; color: #1e3a5f; font-weight: 700; margin-bottom: 5px; }
    .event-meta { color: #64748b; font-size: 0.9rem; }
    .event-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 10px;
    }
    .badge-exam { background: #fee2e2; color: #dc2626; }
    .badge-event { background: #dbeafe; color: #2563eb; }
</style>

<div class="section-header">
    <h2><i class="fas fa-bullhorn" style="margin-right: 10px; color: #2563eb;"></i>Official Announcements</h2>
    <p>Academic notices from the Secretary and Examination Offices</p>
</div>

@forelse($announcements as $announcement)
<div class="event-card" style="border-left: 5px solid {{ $announcement->sender_office == 'Examination Office' ? '#dc2626' : '#2563eb' }};">
    <div class="event-date" style="background: {{ $announcement->sender_office == 'Examination Office' ? '#dc2626' : '#2563eb' }};">
        <span class="event-date-day">{{ $announcement->created_at->format('d') }}</span>
        <span class="event-date-month">{{ $announcement->created_at->format('M') }}</span>
    </div>
    <div class="event-info">
        <div class="event-title">
            {{ $announcement->message }}
            <span class="event-badge" style="background: {{ $announcement->sender_office == 'Examination Office' ? '#fee2e2' : '#dbeafe' }}; color: {{ $announcement->sender_office == 'Examination Office' ? '#dc2626' : '#2563eb' }};">
                {{ $announcement->sender_office }}
            </span>
        </div>
        <div class="event-meta">
            <i class="fas fa-clock"></i> Posted {{ $announcement->created_at->diffForHumans() }} 
            @if($announcement->event_date)
                | <i class="fas fa-calendar-alt"></i> Event Date: {{ $announcement->event_date->format('M d, Y') }}
            @endif
        </div>
        @if($announcement->link)
            <div style="margin-top: 15px;">
                <a href="{{ $announcement->link }}" class="event-btn" style="background: #2563eb; color: #fff; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: 600;">
                    <i class="fas fa-external-link-alt"></i> {{ $announcement->link_text ?? 'View Details' }}
                </a>
            </div>
        @endif
    </div>
</div>
@empty
<div class="empty-state">
    <i class="fas fa-bell-slash"></i>
    <h4>No New Announcements</h4>
    <p>There are currently no official notices from the administration.</p>
</div>
@endforelse
@endsection