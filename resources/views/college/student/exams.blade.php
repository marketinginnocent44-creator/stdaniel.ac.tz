@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    
    .program-banner {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
    }
    .program-banner h3 { margin: 0 0 10px; }
    .program-banner p { margin: 0; opacity: 0.9; }
    
    .exam-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
    }
    .exam-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
    .exam-course { font-size: 1.1rem; font-weight: 700; color: #1e3a5f; }
    .exam-status { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    .status-upcoming { background: #dbeafe; color: #2563eb; }
    .status-completed { background: #d1fae5; color: #059669; }
    .exam-meta { display: flex; gap: 20px; color: #64748b; font-size: 0.9rem; margin-bottom: 10px; }
    .exam-btn {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }
    .empty-state i { font-size: 3rem; color: #94a3b8; margin-bottom: 20px; }
    .empty-state h4 { color: #64748b; margin-bottom: 10px; }
    
    .session-info {
        background: #f1f5f9;
        padding: 15px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
@endphp

<div class="section-header">
    <h2><i class="fas fa-file-alt" style="margin-right: 10px; color: #2563eb;"></i>Examinations</h2>
    <p>View exam timetable and results</p>
</div>

@if($currentExam)
<div class="session-info">
    <div>
        <span style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Current Active Session</span>
        <h4 style="margin: 0; color: #1e3a5f;">{{ $currentExam->name }} ({{ $currentExam->academic_year }})</h4>
        <div style="font-size: 0.85rem; color: #64748b; margin-top: 5px;">
            <i class="fas fa-graduation-cap"></i> My Program: <strong>{{ $course->name ?? 'Not Assigned' }}</strong>
        </div>
    </div>
    <span class="exam-status status-upcoming" style="background: #dcfce7; color: #166534;">
        <i class="fas fa-check-circle"></i> Official Timetable Published
    </span>
</div>
@endif

@if($hasCourse)
    @if($examSchedules->count() > 0)
        <div style="margin-bottom: 20px;">
            <h3 style="font-size: 1rem; color: #1e3a5f; margin-bottom: 15px;"><i class="fas fa-user-clock"></i> My Personalized Timetable</h3>
            @foreach($examSchedules as $exam)
            <div class="exam-card" style="border-left: 5px solid #2563eb;">
                <div class="exam-header">
                    <span class="exam-course">{{ $exam->exam->name }} - {{ $exam->course->name }}</span>
                    <span class="exam-status status-upcoming"><i class="fas fa-calendar-check"></i> Published</span>
                </div>
                <div class="exam-meta">
                    <span style="font-weight: 700; color: #1e3a5f;"><i class="fas fa-calendar"></i> {{ $exam->exam_date->format('l, M d, Y') }}</span>
                    <span style="font-weight: 700; color: #dc2626;"><i class="fas fa-clock"></i> {{ $exam->start_time }} - {{ $exam->end_time }}</span>
                    <span><i class="fas fa-map-marker-alt"></i> {{ $exam->venue->name }}</span>
                </div>
                <div style="margin-top: 15px; font-size: 0.85rem; color: #64748b;">
                    <i class="fas fa-user-tie"></i> Invigilator: {{ $exam->invigilator->name }}
                </div>
            </div>
            @endforeach
        </div>
    @else
    <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <h4>No Personal Timetable Released</h4>
        <p>The examination office hasn't published the timetable for your specific program yet.</p>
    </div>
    @endif

    <!-- Whole Timetable (Published by Exam Officer) -->
    @if($fullTimetable->count() > 0)
    <div style="margin-top: 50px; padding-top: 30px; border-top: 2px dashed #e2e8f0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 1.2rem; color: #1e3a5f; margin: 0;"><i class="fas fa-globe"></i> Full Institutional Timetable</h3>
            <span style="font-size: 0.75rem; font-weight: 800; color: #64748b; background: #f1f5f9; padding: 5px 12px; border-radius: 20px;">
                {{ $fullTimetable->count() }} TOTAL SCHEDULES
            </span>
        </div>
        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 25px;">This is the complete list of all examinations published by the Examination Officer for this session.</p>

        <div style="overflow-x: auto; background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px 20px; color: #1e3a5f; font-weight: 800; font-size: 0.8rem; text-transform: uppercase;">Date & Time</th>
                        <th style="padding: 15px 20px; color: #1e3a5f; font-weight: 800; font-size: 0.8rem; text-transform: uppercase;">Program / Course</th>
                        <th style="padding: 15px 20px; color: #1e3a5f; font-weight: 800; font-size: 0.8rem; text-transform: uppercase;">Venue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fullTimetable as $schedule)
                    <tr style="border-bottom: 1px solid #f1f5f9; {{ ($userRegistration && $schedule->course_id == $userRegistration->course_id) ? 'background: #f0f7ff;' : '' }}">
                        <td style="padding: 15px 20px;">
                            <div style="font-weight: 700; color: #1e3a5f;">{{ $schedule->exam_date->format('d M Y') }}</div>
                            <div style="font-size: 0.8rem; color: #dc2626; font-weight: 600;">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                        </td>
                        <td style="padding: 15px 20px;">
                            <div style="font-weight: 700; color: #1e3a5f;">{{ $schedule->course->name }}</div>
                            @if($userRegistration && $schedule->course_id == $userRegistration->course_id)
                                <span style="font-size: 0.7rem; background: #2563eb; color: white; padding: 2px 8px; border-radius: 10px; font-weight: 800;">MY COURSE</span>
                            @endif
                        </td>
                        <td style="padding: 15px 20px;">
                            <div style="font-weight: 600; color: #64748b;"><i class="fas fa-map-marker-alt" style="color: #cbd5e1;"></i> {{ $schedule->venue->name }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
@else
<div class="empty-state">
    <i class="fas fa-user-slash"></i>
    <h4>Program Not Assigned</h4>
    <p>Please contact the admission office to finalize your program enrollment to see your exams.</p>
</div>
@endif
@endsection