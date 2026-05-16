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
        padding: 30px;
        margin-bottom: 30px;
    }
    .program-banner h3 { margin: 0 0 10px; }
    .program-banner p { margin: 0; opacity: 0.9; }
    
    .course-card {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }
    .course-header { display: flex; justify-content: space-between; margin-bottom: 15px; align-items: center; }
    .course-code { background: #2563eb; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; }
    .course-name { font-size: 1.1rem; color: #1e3a5f; font-weight: 700; margin: 8px 0; }
    .course-meta { color: #64748b; font-size: 0.9rem; margin-bottom: 15px; }
    .download-btn {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .download-btn:hover { background: #1d4ed8; }
    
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
    <h2><i class="fas fa-book" style="margin-right: 10px; color: #2563eb;"></i>Course Modules</h2>
    <p>Your enrolled courses and learning materials</p>
</div>

@if($course)
<div class="program-banner">
    <h3><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>{{ $course->name }}</h3>
    <p>{{ $category?->name }} | Duration: {{ $course->duration }} | Fee: TZS {{ number_format($course->fee, 0) }}</p>
</div>

<div class="mandatory-notice mb-4" style="background: #fff7ed; border: 1px solid #ffedd5; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
    <div style="display: flex; align-items: center; gap: 10px; color: #9a3412;">
        <i class="fas fa-exclamation-circle"></i>
        <span style="font-weight: 700; font-size: 0.9rem;">CORE REQUIREMENT: Entrepreneurship</span>
    </div>
    <p style="margin: 5px 0 0; font-size: 0.85rem; color: #7c2d12;">This module is mandatory for all institutional programs and must be completed to qualify for graduation.</p>
</div>

@if($mandatoryCourse && $mandatoryCourse->id != $course->id)
    <div class="course-card" style="border-left: 6px solid #f97316;">
        <div class="course-header">
            <span class="course-code" style="background: #f97316;">CORE</span>
            <span style="font-size: 0.75rem; font-weight: 800; color: #ea580c; text-transform: uppercase;">Institutional Requirement</span>
        </div>
        <div class="course-name">{{ $mandatoryCourse->name }}</div>
        <p class="course-meta">{{ $mandatoryCourse->description }}</p>
        <p class="course-meta"><strong>Status:</strong> Enrolled (Mandatory)</p>
        <a href="#" class="download-btn" style="background: #f97316;"><i class="fas fa-book"></i> Module Details</a>
    </div>
@endif

@if($subjects->count() > 0)
    @foreach($subjects as $subject)
    <div class="course-card">
        <div class="course-header">
            <span class="course-code">{{ $subject->code ?? $course->code }}</span>
        </div>
        <div class="course-name">{{ $subject->name }}</div>
        <p class="course-meta">Semester: {{ $subject->semester }} | Hours: {{ $subject->hours }}</p>
        <a href="#" class="download-btn"><i class="fas fa-download"></i> Materials</a>
    </div>
    @endforeach
@else
    <div class="course-card">
        <div class="course-header">
            <span class="course-code">{{ $course->code }}</span>
        </div>
        <div class="course-name">{{ $course->name }}</div>
        <p class="course-meta">{{ $course->description }}</p>
        <p class="course-meta"><strong>Duration:</strong> {{ $course->duration }} | <strong>Fee:</strong> TZS {{ number_format($course->fee, 0) }}</p>
        <a href="#" class="download-btn"><i class="fas fa-download"></i> View Course Details</a>
    </div>
@endif
@else
<div class="empty-state">
    <i class="fas fa-book-open"></i>
    <h4>No Course Enrolled</h4>
    <p>Please complete your registration and select a program first.</p>
</div>
@endif
@endsection