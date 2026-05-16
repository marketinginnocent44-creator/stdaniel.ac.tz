@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    
    .program-info {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
    }
    .program-info h3 { margin: 0 0 10px; }
    .program-info p { margin: 0; opacity: 0.9; }
    
    .subjects-list { margin-bottom: 30px; }
    .subject-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .subject-name { font-weight: 700; color: #1e3a5f; }
    .subject-details { color: #64748b; font-size: 0.9rem; }
    
    .timetable-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #e2e8f0;
        overflow-x: auto;
    }
    .timetable-table { width: 100%; border-collapse: collapse; min-width: 600px; }
    .timetable-table th, .timetable-table td { padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
    .timetable-table th { background: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
    .timetable-table td { color: #1e3a5f; }
    .time-slot { font-weight: 600; color: #2563eb; min-width: 120px; }
    .no-class { color: #94a3b8; font-style: italic; }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }
    .empty-state i { font-size: 3rem; color: #94a3b8; margin-bottom: 20px; }
    .empty-state h4 { color: #64748b; margin-bottom: 10px; }
    .empty-state p { color: #94a3b8; }
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
$subjects = $course ? ($course->subjects ?? collect([])) : collect([]);
@endphp

<div class="section-header">
    <h2><i class="fas fa-calendar-alt" style="margin-right: 10px; color: #2563eb;"></i>Class Timetable</h2>
    <p>Your weekly class schedule based on your enrolled program</p>
</div>

@if($course)
<div class="program-info">
    <h3><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>{{ $course->name }}</h3>
    <p>Category: {{ $category?->name ?? 'N/A' }} | Duration: {{ $course->duration }}</p>
</div>

@if($subjects->count() > 0)
<div class="subjects-list">
    <h4 style="color: #1e3a5f; margin-bottom: 15px;"><i class="fas fa-book" style="margin-right: 8px;"></i>Your Subjects This Semester</h4>
    @foreach($subjects as $subject)
    <div class="subject-item">
        <div>
            <div class="subject-name">{{ $subject->name }}</div>
            <div class="subject-details">{{ $subject->code ?? '' }} | {{ $subject->hours }} hours</div>
        </div>
        <span class="profile-badge badge-active"><i class="fas fa-check-circle"></i> Enrolled</span>
    </div>
    @endforeach
</div>
@else
<div class="subjects-list">
    <h4 style="color: #1e3a5f; margin-bottom: 15px;"><i class="fas fa-book" style="margin-right: 8px;"></i>Your Subjects</h4>
    <div class="subject-item">
        <div>
            <div class="subject-name">{{ $course->name }}</div>
            <div class="subject-details">{{ $course->code ?? '' }} | {{ $course->duration }}</div>
        </div>
        <span class="profile-badge badge-active"><i class="fas fa-check-circle"></i> Enrolled</span>
    </div>
</div>
@endif

<div class="timetable-card">
    <h4 style="color: #1e3a5f; margin-bottom: 20px;"><i class="fas fa-calendar-week" style="margin-right: 8px;"></i>Weekly Teaching Schedule</h4>
    @if($hasCourse)
        @if($teachingSchedules->count() > 0)
        <table class="timetable-table">
            <!-- Table content ... -->
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject/Course</th>
                    <th>Venue</th>
                    <th>Teacher</th>
                </tr>
            </thead>
            <tbody>
                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                    @if(isset($teachingSchedules[$day]))
                        @foreach($teachingSchedules[$day] as $schedule)
                        <tr>
                            <td style="font-weight: 700;">{{ $day }}</td>
                            <td class="time-slot">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                            <td>
                                <div class="subject-name">
                                    @if($schedule->subject)
                                        {{ $schedule->subject->name }}
                                    @else
                                        @if(str_contains(strtolower($schedule->venue), 'library'))
                                            Library Session
                                        @elseif(str_contains(strtolower($schedule->venue), 'computer'))
                                            Computer Lab
                                        @elseif(str_contains(strtolower($schedule->venue), 'workshop'))
                                            Workshop Session
                                        @else
                                            General Study
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td>{{ $schedule->venue }}</td>
                            <td style="font-size: 0.85rem;">{{ $schedule->teacher->name ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                    @endif
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h4>No Teaching Schedule Released</h4>
            <p>The teaching timetable for your program hasn't been uploaded yet.</p>
        </div>
        @endif
    @else
    <div class="empty-state">
        <i class="fas fa-user-slash"></i>
        <h4>Program Not Assigned</h4>
        <p>You are not currently enrolled in any academic program. Please contact the admission office.</p>
    </div>
    @endif
</div>

<!-- Exam Timetable Section -->
@if($hasCourse && $examSchedules->count() > 0)
<div class="timetable-card" style="margin-top: 40px; border-top: 4px solid #dc2626;">
    <h4 style="color: #1e3a5f; margin-bottom: 20px;"><i class="fas fa-file-invoice" style="margin-right: 8px; color: #dc2626;"></i>Examination Timetable</h4>
    <table class="timetable-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Course</th>
                <th>Venue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($examSchedules as $exam)
            <tr>
                <td style="font-weight: 700; color: #dc2626;">{{ $exam->exam_date->format('D, M d, Y') }}</td>
                <td class="time-slot">{{ $exam->start_time }} - {{ $exam->end_time }}</td>
                <td>
                    <div class="subject-name">{{ $exam->course->name }}</div>
                </td>
                <td><span style="background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-weight: 700;">{{ $exam->venue->name }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div style="margin-top: 20px; padding: 15px; background: #fef3c7; border-radius: 10px; border: 1px dashed #f59e0b;">
    <p style="margin: 0; color: #92400e; font-size: 0.9rem;">
        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
        Timetable is subject to change. Please check regularly for updates from your instructor.
    </p>
</div>
@else
<div class="empty-state">
    <i class="fas fa-calendar-times"></i>
    <h4>No Timetable Available</h4>
    <p>Please complete your registration and enroll in a program first.</p>
</div>
@endif
@endsection