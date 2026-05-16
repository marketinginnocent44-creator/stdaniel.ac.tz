@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    .doc-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e2e8f0;
    }
    .doc-info h4 { margin: 0 0 5px; color: #1e3a5f; }
    .doc-info p { margin: 0; color: #64748b; font-size: 0.9rem; }
    .doc-actions a {
        background: #2563eb;
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .status-verified { color: #059669; }
    .upload-btn {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<div class="section-header">
    <h2><i class="fas fa-folder" style="margin-right: 10px; color: #2563eb;"></i>Documents</h2>
    <p>Your personal documents and certificates</p>
</div>

<div class="doc-card">
    <div class="doc-info">
        <h4><i class="fas fa-envelope" style="margin-right: 8px; color: #2563eb;"></i>Admission Letter</h4>
        <p>Issued: January 20, 2026</p>
    </div>
    <div class="doc-actions">
        <span class="status-verified"><i class="fas fa-check-circle"></i> Verified</span>
        <a href="#" style="margin-left: 15px;"><i class="fas fa-download"></i> Download</a>
    </div>
</div>

<div class="doc-card">
    <div class="doc-info">
        <h4><i class="fas fa-id-card" style="margin-right: 8px; color: #2563eb;"></i>Student ID Card</h4>
        <p>Valid until: December 2026</p>
    </div>
    <div class="doc-actions">
        <a href="#"><i class="fas fa-eye"></i> View</a>
    </div>
</div>

<div class="doc-card">
    <div class="doc-info">
        <h4><i class="fas fa-certificate" style="margin-right: 8px; color: #2563eb;"></i>Completion Certificate</h4>
        <p>Expected: June 2026</p>
    </div>
    <div class="doc-actions">
        <span style="color: #94a3b8;">Pending</span>
    </div>
</div>

<div class="doc-card">
    <div class="doc-info">
        <h4><i class="fas fa-upload" style="margin-right: 8px; color: #2563eb;"></i>Upload Personal Document</h4>
        <p>Additional documents (PDF, JPG)</p>
    </div>
    <div class="doc-actions">
        <a href="#"><i class="fas fa-upload"></i> Upload</a>
    </div>
</div>
@endsection