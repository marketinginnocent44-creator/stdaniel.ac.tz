@extends('college.student-layout')

@section('student_content')
<style>
    .profile-header {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 30px;
        padding-bottom: 25px;
        border-bottom: 2px solid #f1f5f9;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-size: 3rem;
        font-weight: 800;
        position: relative;
        overflow: hidden;
    }
    .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-edit {
        position: absolute;
        bottom: 0;
        right: 0;
        background: #059669;
        color: #fff;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.9rem;
        border: 3px solid #fff;
    }
    .profile-header-info h2 { margin: 0 0 5px; color: #1e3a5f; }
    .profile-header-info p { margin: 0; color: #64748b; font-size: 0.9rem; }
    .profile-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-top: 8px;
    }
    .badge-active, .badge-accepted { background: #d1fae5; color: #059669; }
    .badge-pending { background: #fef3c7; color: #d97706; }
    .badge-rejected { background: #fee2e2; color: #dc2626; }
    .badge-deferred { background: #dbeafe; color: #2563eb; }
    .badge-graduated { background: #e0e7ff; color: #4f46e5; }

    .stats-row { display: flex; gap: 15px; margin-bottom: 25px; }
    .stat-box { flex: 1; background: #f8fafc; border-radius: 12px; padding: 15px; text-align: center; border: 1px solid #e2e8f0; }
    .stat-box h3 { margin: 0; color: #2563eb; font-size: 1.5rem; }
    .stat-box p { margin: 5px 0 0; color: #64748b; font-size: 0.8rem; }

    .completion-bar { background: #e2e8f0; border-radius: 10px; height: 18px; overflow: hidden; margin-bottom: 8px; }
    .completion-fill { height: 100%; background: linear-gradient(90deg, #059669, #10b981); border-radius: 10px; transition: width 0.3s; }
    
    .edit-btn {
        background: #2563eb;
        color: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .edit-btn:hover { background: #1d4ed8; }

    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .info-card { background: #f8fafc; border-radius: 14px; padding: 20px; border: 1px solid #e2e8f0; }
    .info-card h4 { color: #1e3a5f; margin: 0 0 15px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; }
    .info-card h4 i { color: #2563eb; }
    .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e2e8f0; }
    .info-row:last-child { border-bottom: none; }
    .info-label { color: #64748b; font-size: 0.85rem; }
    .info-value { color: #1e3a5f; font-weight: 600; font-size: 0.9rem; }
    .info-value.empty { color: #94a3b8; font-style: italic; }
</style>

@php
$fields = [
    'first_name' => $userRegistration->first_name ?? null,
    'last_name' => $userRegistration->last_name ?? null,
    'email' => $userRegistration->email ?? null,
    'phone' => $userRegistration->phone ?? null,
    'date_of_birth' => $userRegistration->date_of_birth ?? null,
    'gender' => $userRegistration->gender ?? null,
    'residential_area' => $userRegistration->residential_area ?? null,
    'place_of_birth' => $userRegistration->place_of_birth ?? null,
    'religion' => $userRegistration->religion ?? null,
    'parent_name' => $userRegistration->parent_name ?? null,
    'parent_phone' => $userRegistration->parent_phone ?? null,
    'parent_residential_area' => $userRegistration->parent_residential_area ?? null,
    'program' => $userRegistration->program ?? null,
];
$filled = array_filter($fields);
$completion = count($fields) > 0 ? round(count($filled) / count($fields) * 100) : 0;

$studentId = $userRegistration->student_id ?? 'STD-' . str_pad($userRegistration->id ?? 0, 5, '0', STR_PAD_LEFT);
$appStatus = $userRegistration->status ?? 'pending';
$enrollStatus = $userRegistration->enrollment_status ?? 'active';
@endphp

<div class="profile-header">
    <div class="profile-avatar">
        @if(!empty($userRegistration->profile_photo))
            <img src="{{ asset('storage/' . $userRegistration->profile_photo) }}" alt="Photo">
        @else
            {{ isset($userRegistration->first_name) ? strtoupper(substr($userRegistration->first_name, 0, 1)) : 'S' }}
        @endif
        <label class="avatar-edit" for="photo-upload" title="Change Photo">
            <i class="fas fa-camera"></i>
        </label>
        <input type="file" id="photo-upload" name="profile_photo" accept="image/*" style="display: none;">
    </div>
    <div class="profile-header-info">
        <h2>{{ ($userRegistration->first_name ?? '') . ' ' . ($userRegistration->last_name ?? '') }}</h2>
        <p><i class="fas fa-id-card" style="margin-right: 6px;"></i>{{ $studentId }}</p>
        <span class="profile-badge badge-{{ $appStatus }}">
            @if($appStatus === 'accepted')
                <i class="fas fa-check-circle"></i> ADMITTED
            @elseif($appStatus === 'rejected')
                <i class="fas fa-times-circle"></i> REJECTED
            @else
                <i class="fas fa-clock"></i> PENDING
            @endif
        </span>
    </div>
</div>

<div class="stats-row">
    <div class="stat-box">
        <h3>{{ $completion }}%</h3>
        <p>Profile Complete</p>
    </div>
    <div class="stat-box">
        <h3>{{ $userRegistration->year_of_study ?? 1 }}</h3>
        <p>Year of Study</p>
    </div>
    <div class="stat-box">
        <h3>{{ $userRegistration->created_at ? $userRegistration->created_at->format('M Y') : 'N/A' }}</h3>
        <p>Admission Date</p>
    </div>
</div>

<div style="margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
        <strong style="color: #1e3a5f; font-size: 0.9rem;">Profile Completion</strong>
        <span style="font-size: 0.8rem; color: #64748b;">{{ count($filled) }}/{{ count($fields) }} fields</span>
    </div>
    <div class="completion-bar">
        <div class="completion-fill" style="width: {{ $completion }}%;"></div>
    </div>
</div>

<a href="#" class="edit-btn" onclick="document.getElementById('edit-profile-modal').style.display='block'; return false;">
    <i class="fas fa-edit"></i> Edit Profile
</a>

<div class="info-grid" style="margin-top: 25px;">
    <div class="info-card">
        <h4><i class="fas fa-user"></i> Personal Information</h4>
        <div class="info-row">
            <span class="info-label">Student ID</span>
            <span class="info-value">{{ $studentId }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Full Name</span>
            <span class="info-value {{ !$userRegistration->first_name ? 'empty' : '' }}">
                {{ trim(($userRegistration->first_name ?? '') . ' ' . ($userRegistration->last_name ?? '')) ?: 'Not set' }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Email Address</span>
            <span class="info-value {{ !$userRegistration->email ? 'empty' : '' }}">{{ $userRegistration->email ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Phone Number</span>
            <span class="info-value {{ !$userRegistration->phone ? 'empty' : '' }}">{{ $userRegistration->phone ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">National ID / Passport</span>
            <span class="info-value {{ !$userRegistration->national_id ? 'empty' : '' }}">{{ $userRegistration->national_id ?? 'Not set' }}</span>
        </div>
    </div>

    <div class="info-card">
        <h4><i class="fas fa-calendar"></i> Personal Details</h4>
        <div class="info-row">
            <span class="info-label">Date of Birth</span>
            <span class="info-value {{ !$userRegistration->date_of_birth ? 'empty' : '' }}">{{ $userRegistration->date_of_birth ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Gender</span>
            <span class="info-value {{ !$userRegistration->gender ? 'empty' : '' }}">{{ $userRegistration->gender ? ucfirst($userRegistration->gender) : 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Place of Birth</span>
            <span class="info-value {{ !$userRegistration->place_of_birth ? 'empty' : '' }}">{{ $userRegistration->place_of_birth ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Religion</span>
            <span class="info-value {{ !$userRegistration->religion ? 'empty' : '' }}">{{ $userRegistration->religion ?? 'Not set' }}</span>
        </div>
    </div>

    <div class="info-card">
        <h4><i class="fas fa-graduation-cap"></i> Academic Information</h4>
        <div class="info-row">
            <span class="info-label">Course/Program</span>
            <span class="info-value {{ !$userRegistration->program ? 'empty' : '' }}">{{ $userRegistration->program ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Course Code</span>
            <span class="info-value {{ !$userRegistration->course ? 'empty' : '' }}">
                {{ $userRegistration->course->code ?? 'N/A' }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Department</span>
            <span class="info-value {{ !$userRegistration->course?->category ? 'empty' : '' }}">
                {{ $userRegistration->course?->category?->name ?? 'N/A' }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Duration</span>
            <span class="info-value {{ !$userRegistration->course ? 'empty' : '' }}">
                {{ $userRegistration->course?->duration ?? 'N/A' }}
            </span>
        </div>
    </div>

    <div class="info-card">
        <h4><i class="fas fa-user-graduate"></i> Year & Status</h4>
        <div class="info-row">
            <span class="info-label">Year of Study</span>
            <span class="info-value">Year {{ $userRegistration->year_of_study ?? 1 }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Enrollment Status</span>
            <span class="info-value">
                <span class="profile-badge badge-{{ $enrollStatus }}">{{ ucfirst($enrollStatus) }}</span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Admission Date</span>
            <span class="info-value">{{ $userRegistration->created_at ? $userRegistration->created_at->format('M d, Y') : 'Not set' }}</span>
        </div>
    </div>

    <div class="info-card">
        <h4><i class="fas fa-map-marker-alt"></i> Location</h4>
        <div class="info-row">
            <span class="info-label">Residential Area</span>
            <span class="info-value {{ !$userRegistration->residential_area ? 'empty' : '' }}">{{ $userRegistration->residential_area ?? 'Not set' }}</span>
        </div>
    </div>

    <div class="info-card">
        <h4><i class="fas fa-user-friends"></i> Guardian / Sponsor</h4>
        <div class="info-row">
            <span class="info-label">Guardian Name</span>
            <span class="info-value {{ !$userRegistration->parent_name ? 'empty' : '' }}">{{ $userRegistration->parent_name ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Guardian Phone</span>
            <span class="info-value {{ !$userRegistration->parent_phone ? 'empty' : '' }}">{{ $userRegistration->parent_phone ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Guardian Area</span>
            <span class="info-value {{ !$userRegistration->parent_residential_area ? 'empty' : '' }}">{{ $userRegistration->parent_residential_area ?? 'Not set' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Sponsor</span>
            <span class="info-value {{ !$userRegistration->sponsor ? 'empty' : '' }}">{{ $userRegistration->sponsor ?? 'Not set' }}</span>
        </div>
    </div>

    <div class="info-card">
        <h4><i class="fas fa-info-circle"></i> Application Status</h4>
        <div class="info-row">
            <span class="info-label">Application Status</span>
            <span class="info-value">
                @if($appStatus === 'accepted')
                    <span style="color: #059669;"><i class="fas fa-check"></i> Accepted</span>
                @elseif($appStatus === 'rejected')
                    <span style="color: #dc2626;"><i class="fas fa-times"></i> Rejected</span>
                @else
                    <span style="color: #d97706;"><i class="fas fa-clock"></i> Pending Review</span>
                @endif
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Registration No.</span>
            <span class="info-value">ST-{{ str_pad($userRegistration->id ?? 0, 5, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>
</div>
@endsection