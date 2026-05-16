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
    .search-box {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        margin-bottom: 20px;
    }
    .book-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        gap: 20px;
        border: 1px solid #e2e8f0;
    }
    .book-cover {
        width: 80px;
        height: 110px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 2rem;
    }
    .book-info h4 { margin: 0 0 8px; color: #1e3a5f; }
    .book-info p { margin: 0 0 5px; color: #64748b; font-size: 0.9rem; }
    .book-status { color: #059669; font-weight: 600; }
    .borrow-btn {
        background: #2563eb;
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }
    .borrowed-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
    }
    .due-date { color: #dc2626; font-weight: 600; }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }
    .empty-state i { font-size: 3rem; color: #94a3b8; margin-bottom: 20px; }
    .empty-state h4 { color: #64748b; margin-bottom: 10px; }
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
@endphp

<div class="section-header">
    <h2><i class="fas fa-book-reader" style="margin-right: 10px; color: #2563eb;"></i>Library</h2>
    <p>Books relevant to your program</p>
</div>

@if($course)
<div class="program-banner">
    <h3><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i>{{ $course->name }}</h3>
    <p>{{ $category?->name }} | Duration: {{ $course->duration }}</p>
</div>

<input type="text" class="search-box" placeholder="Search for {{ $course->name }} books...">

<h4 style="color: #1e3a5f; margin-bottom: 15px;">Recommended Books for {{ $course->name }}</h4>

<div class="book-card">
    <div class="book-cover"><i class="fas fa-book"></i></div>
    <div class="book-info">
        <h4>{{ $course->name }} - Main Textbook</h4>
        <p>Course Materials | {{ $category?->name }}</p>
        <span class="book-status"><i class="fas fa-check"></i> Available</span>
        <div style="margin-top: 10px;"><a href="#" class="borrow-btn">Borrow</a></div>
    </div>
</div>

<div class="book-card">
    <div class="book-cover"><i class="fas fa-book"></i></div>
    <div class="book-info">
        <h4>Practical Guide to {{ $course->name }}</h4>
        <p>Workbook | {{ $category?->name }}</p>
        <span class="book-status"><i class="fas fa-check"></i> Available</span>
        <div style="margin-top: 10px;"><a href="#" class="borrow-btn">Borrow</a></div>
    </div>
</div>

<div class="borrowed-card">
    <h4 style="margin: 0 0 8px; color: #1e3a5f;">Course Notes</h4>
    <p style="margin: 0 0 8px; color: #64748b;">Personal notes and materials</p>
    <span style="color: #64748b;"><i class="fas fa-info-circle"></i> Bring your own notebook</span>
</div>
@else
<div class="empty-state">
    <i class="fas fa-book-reader"></i>
    <h4>Library Access</h4>
    <p>Please enroll in a program to access library resources.</p>
</div>
@endif
@endsection