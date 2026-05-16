@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    .stat-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 40px; }
    .stat-card {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 16px;
        padding: 25px;
        color: #fff;
    }
    .stat-card.success { background: linear-gradient(135deg, #059669, #10b981); }
    .stat-card.warning { background: linear-gradient(135deg, #d97706, #f59e0b); }
    .stat-card h3 { margin: 0 0 8px; font-size: 2rem; }
    .stat-card p { margin: 0; opacity: 0.9; font-size: 0.9rem; }
    .progress-card { background: #f8fafc; border-radius: 16px; padding: 25px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
    .progress-card h4 { color: #1e3a5f; margin: 0 0 15px; }
    .progress-bar { height: 12px; background: #e2e8f0; border-radius: 6px; overflow: hidden; margin-bottom: 8px; }
    .progress-fill { height: 100%; background: linear-gradient(90deg, #2563eb, #3b82f6); border-radius: 6px; }
    .progress-label { display: flex; justify-content: space-between; font-size: 0.85rem; color: #64748b; }
    
    .course-list { margin-top: 20px; }
    .course-item {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .course-info h5 { margin: 0 0 5px; color: #1e3a5f; font-weight: 600; }
    .course-info p { margin: 0; color: #64748b; font-size: 0.85rem; }
    .course-status { font-size: 0.8rem; font-weight: 600; padding: 5px 12px; border-radius: 20px; }
    .status-active { background: #d1fae5; color: #059669; }
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
@endphp

<div class="section-header">
    <h2><i class="fas fa-chart-line" style="margin-right: 10px; color: #2563eb;"></i>Academic Overview</h2>
    <p>Your current academic status and progress</p>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <h3>Semester I</h3>
        <p>Current Semester</p>
    </div>
    <div class="stat-card success">
        <h3>--</h3>
        <p>Current GPA</p>
    </div>
    <div class="stat-card warning">
        <h3>--</h3>
        <p>Attendance</p>
    </div>
    <div class="stat-card">
        <h3>1</h3>
        <p>Enrolled Courses</p>
    </div>
</div>

<div class="progress-card">
    <h4><i class="fas fa-graduation-cap" style="margin-right: 8px;"></i>Enrolled Program</h4>
    <div class="info-row" style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
        <span style="color: #64748b; font-size: 0.9rem;">Program</span>
        <span style="color: #1e3a5f; font-weight: 600;">{{ $userRegistration->program ?? 'N/A' }}</span>
    </div>
    <div class="info-row" style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
        <span style="color: #64748b; font-size: 0.9rem;">Course Code</span>
        <span style="color: #1e3a5f; font-weight: 600;">{{ $course?->code ?? 'N/A' }}</span>
    </div>
    <div class="info-row" style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
        <span style="color: #64748b; font-size: 0.9rem;">Department</span>
        <span style="color: #1e3a5f; font-weight: 600;">{{ $category?->name ?? 'N/A' }}</span>
    </div>
    <div class="info-row" style="display: flex; justify-content: space-between; padding: 12px 0;">
        <span style="color: #64748b; font-size: 0.9rem;">Duration</span>
        <span style="color: #1e3a5f; font-weight: 600;">{{ $course?->duration ?? 'N/A' }}</span>
    </div>
</div>

<div class="progress-card">
    <h4><i class="fas fa-book" style="margin-right: 8px;"></i>Course Units</h4>
    <div class="course-item">
        <div class="course-info">
            <h5>{{ $course?->name ?? $userRegistration->program ?? 'N/A' }}</h5>
            <p>{{ $course?->code ?? 'N/A' }} | Duration: {{ $course?->duration ?? 'N/A' }}</p>
        </div>
        <span class="course-status status-active"><i class="fas fa-check-circle"></i> Enrolled</span>
    </div>
</div>

<div class="progress-card">
    <h4>Academic Progress</h4>
    <div class="progress-bar"><div class="progress-fill" style="width: 15%;"></div></div>
    <div class="progress-label"><span>Year 1 of {{ preg_match('/(\d+)/', $course?->duration ?? '2', $y) ? $y[1] : 2 }}</span><span>15% Complete</span></div>
</div>

<div style="margin-top: 30px; padding: 20px; background: #eff6ff; border-radius: 12px; border: 1px dashed #3b82f6;">
    <p style="margin: 0; color: #1e40af;"><i class="fas fa-info-circle" style="margin-right: 8px;"></i> Your academic data will be updated as the semester progresses.</p>
</div>
@endsection