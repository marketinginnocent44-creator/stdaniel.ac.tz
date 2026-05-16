<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Staff Dashboard - Excellence College</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('staff.partials.sidebar')

    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Staff Dashboard'])

        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $totalRegistrations }}</h3>
                        <p>Total Registrations</p>
                    </div>
                </div>

                @if(session('staff_role') == 'admin')
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $totalStaff }}</h3>
                        <p>Active Staff</p>
                    </div>
                </div>
                @endif

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $todayRegistrations }}</h3>
                        <p>New Applications Today</p>
                    </div>
                </div>

                @if(session('staff_role') == 'admin')
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $statusCounts['pending'] ?? 0 }}</h3>
                        <p>Pending Applications</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Secretary Quick Access for Admin -->
            @if(session('staff_role') == 'admin')
            <div class="card" style="margin-bottom: 30px;">
                <div class="card-header">
                    <h2><i class="fas fa-briefcase"></i> Secretary Office</h2>
                    <p>Access administrative tools for student records, admissions, and documents</p>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="{{ route('staff.secretary.dashboard') }}" class="quick-btn">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Secretary Dashboard</span>
                        </a>
                        <a href="{{ route('staff.secretary.students') }}" class="quick-btn">
                            <i class="fas fa-users-cog"></i>
                            <span>Student Records</span>
                        </a>
                        <a href="{{ route('staff.secretary.admissions') }}" class="quick-btn">
                            <i class="fas fa-user-check"></i>
                            <span>Process Admissions</span>
                        </a>
                        <a href="{{ route('staff.secretary.documents') }}" class="quick-btn">
                            <i class="fas fa-folder-open"></i>
                            <span>Documents</span>
                        </a>
                        <a href="{{ route('staff.news.create') }}" class="quick-btn">
                            <i class="fas fa-bullhorn"></i>
                            <span>Create Announcement</span>
                        </a>
                        <a href="{{ route('staff.chancellor.dashboard') }}" class="quick-btn" style="background: #0f172a; color: white;">
                            <i class="fas fa-crown" style="color: #fbbf24;"></i>
                            <span>Chancellor Hub</span>
                        </a>
                        <a href="{{ route('staff.secretary.reports') }}" class="quick-btn">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Staff & Teachers Quick Access for Admin & Admission -->
            @if(session('staff_role') == 'admin' || session('staff_role') == 'admission')
            <div class="card" style="margin-bottom: 30px;">
                <div class="card-header">
                    <h2><i class="fas fa-users"></i> Staff &amp; Teachers</h2>
                    <p>View all staff members or register a new teacher or staff account</p>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="{{ route('staff.admission.staff.index') }}" class="quick-btn">
                            <i class="fas fa-users"></i>
                            <span>All Staff Members</span>
                        </a>
                        <a href="{{ route('staff.admission.teachers.index') }}" class="quick-btn">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Teacher Registry</span>
                        </a>
                        @if(session('staff_role') == 'admin')
                        <a href="{{ route('staff.admission.staff.create') }}" class="quick-btn">
                            <i class="fas fa-user-plus"></i>
                            <span>Register New Staff</span>
                        </a>
                        @endif
                        <a href="{{ route('staff.admission.teachers.create') }}" class="quick-btn">
                            <i class="fas fa-user-plus"></i>
                            <span>Register New Teacher</span>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Registrations -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-clipboard-list"></i> Recent Applications</h2>
                    <a href="{{ route('staff.registrations') }}" class="btn-primary">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Program</th>
                                    <th>Status</th>
                                    <th>Applied</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRegistrations as $reg)
                                <tr>
                                    <td style="font-weight: 600;">#{{ $reg->id }}</td>
                                    <td>{{ $reg->first_name }} {{ $reg->last_name }}</td>
                                    <td>{{ $reg->email }}</td>
                                    <td>{{ $reg->course->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $reg->status }}">
                                            {{ ucfirst($reg->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $reg->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('staff.registration.view', $reg->id) }}" class="action-btn btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                        <p>No applications yet</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>