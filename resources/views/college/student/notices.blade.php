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
    .notice-card {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }
    .notice-card.urgent { border-left: 4px solid #dc2626; }
    .notice-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
    .notice-title { font-size: 1.1rem; color: #1e3a5f; font-weight: 700; }
    .notice-date { color: #64748b; font-size: 0.85rem; }
    .notice-body { color: #334155; line-height: 1.6; }
    .urgent-badge { background: #dc2626; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
@endphp

<div class="section-header">
    <h2><i class="fas fa-bullhorn" style="margin-right: 10px; color: #2563eb;"></i>Announcements</h2>
    <p>School announcements and notices for your program</p>
</div>

@if($course)
<div class="program-banner">
    <h3><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>{{ $course->name }}</h3>
    <p>{{ $category?->name }} | Duration: {{ $course->duration }}</p>
</div>
@endif

<div class="notice-card urgent">
    <div class="notice-header">
        <span class="notice-title">Exam Schedule - {{ $course->name ?? 'Semester' }}</span>
        <span class="urgent-badge"><i class="fas fa-exclamation-triangle"></i> Urgent</span>
    </div>
    <p class="notice-date">Posted: April 2026</p>
    <p class="notice-body">The final examinations for {{ $category?->name }} programs will commence at the end of the course. Detailed timetable will be released one week before the exam date.</p>
</div>

<div class="notice-card">
    <div class="notice-header">
        <span class="notice-title">Practical Assessment</span>
        <span class="notice-date">April 2026</span>
    </div>
    <p class="notice-body">All {{ $category?->name }} students must complete their practical hours before the final examination.</p>
</div>

<div class="notice-card">
    <div class="notice-header">
        <span class="notice-title">Fee Payment Reminder</span>
        <span class="notice-date">April 2026</span>
    </div>
    <p class="notice-body">All students are reminded that the second installment of fees is due at the end of the course. Please settle your outstanding balance.</p>
</div>
@endsection