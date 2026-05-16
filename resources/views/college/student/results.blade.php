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
    .gpa-card {
        background: linear-gradient(135deg, #059669, #10b981);
        color: #fff;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
    }
    .gpa-label { opacity: 0.9; }
    .gpa-value { font-size: 3rem; font-weight: 800; }
    .result-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        border: 1px solid #e2e8f0;
    }
    .result-info h4 { margin: 0 0 5px; color: #1e3a5f; }
    .result-info p { margin: 0; color: #64748b; font-size: 0.9rem; }
    .grade { font-size: 1.5rem; font-weight: 800; }
    .grade-a { color: #059669; }
    .grade-b { color: #2563eb; }
    .grade-pending { color: #d97706; }
    .download-btn {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 12px 24px;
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
    <h2><i class="fas fa-chart-bar" style="margin-right: 10px; color: #2563eb;"></i>Results & Transcripts</h2>
    <p>View your academic results</p>
</div>

@if($course)
<div class="program-banner">
    <h3><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>{{ $course->name }}</h3>
    <p>{{ $category?->name }} | Duration: {{ $course->duration }}</p>
</div>

<div class="gpa-card">
    <div class="gpa-label">Current Status</div>
    <div class="gpa-value">--</div>
    <div>{{ $course->name }} - In Progress</div>
</div>

<div style="margin-bottom: 30px;"><a href="#" class="download-btn"><i class="fas fa-download"></i> Download Transcript</a></div>

<div class="result-card">
    <div class="result-info">
        <h4>{{ $course->name }} - Theory</h4>
        <p>{{ $course->code ?? '' }} | Assessment</p>
    </div>
    <div class="grade grade-pending">--</div>
</div>

<div class="result-card">
    <div class="result-info">
        <h4>{{ $course->name }} - Practical</h4>
        <p>{{ $course->code ?? '' }} | Practical Assessment</p>
    </div>
    <div class="grade grade-pending">--</div>
</div>

<div class="result-card">
    <div class="result-info">
        <h4>{{ $course->name }} - Final Project</h4>
        <p>Capstone Project</p>
    </div>
    <div class="grade grade-pending">--</div>
</div>
@else
<div class="empty-state">
    <i class="fas fa-chart-bar"></i>
    <h4>No Results Yet</h4>
    <p>Please enroll in a program to view your results.</p>
</div>
@endif
@endsection