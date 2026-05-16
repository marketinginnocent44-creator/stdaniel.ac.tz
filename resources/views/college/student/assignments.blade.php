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
    .assignment-card {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }
    .assignment-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
    .assignment-title { font-size: 1.1rem; color: #1e3a5f; font-weight: 700; }
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-submitted { background: #d1fae5; color: #059669; }
    .assignment-meta { color: #64748b; font-size: 0.9rem; margin-bottom: 15px; }
    .upload-btn {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 10px 20px;
        border-radius: 10px;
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
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
@endphp

<div class="section-header">
    <h2><i class="fas fa-pen" style="margin-right: 10px; color: #2563eb;"></i>Assignments & Coursework</h2>
    <p>View and submit your assignments</p>
</div>

@if($course)
<div class="program-banner">
    <h3><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>{{ $course->name }}</h3>
    <p>{{ $category?->name }} | Duration: {{ $course->duration }}</p>
</div>

<div class="assignment-card">
    <div class="assignment-header">
        <span class="assignment-title">{{ $course->name }} - Theory Assignment</span>
        <span class="status-badge status-pending"><i class="fas fa-clock"></i> Pending</span>
    </div>
    <p class="assignment-meta">Due: End of Course | {{ $category?->name }}</p>
    <a href="#" class="upload-btn"><i class="fas fa-upload"></i> Submit Assignment</a>
</div>

<div class="assignment-card">
    <div class="assignment-header">
        <span class="assignment-title">{{ $course->name }} - Practical Work</span>
        <span class="status-badge status-pending"><i class="fas fa-clock"></i> Pending</span>
    </div>
    <p class="assignment-meta">Due: End of Course | Practical Assessment</p>
    <a href="#" class="upload-btn"><i class="fas fa-upload"></i> Submit Practical</a>
</div>
@else
<div class="empty-state">
    <i class="fas fa-pen"></i>
    <h4>No Assignments</h4>
    <p>Please enroll in a program to see your assignments.</p>
</div>
@endif
@endsection