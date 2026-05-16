<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admission Suite - Excellence College</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admission-container { max-width: 1400px; margin: 0 auto; padding: 2rem; }
        .header { margin-bottom: 3rem; position: relative; }
        .header h1 { font-size: 2.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; }
        .header p { color: #64748b; font-size: 1.1rem; }
        
        .stats-row { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .stat-badge { padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.875rem; font-weight: 500; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .stat-badge strong { color: #0f172a; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; }
        
        .feature-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 2rem;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); border-color: #cbd5e1; }
        
        .card-icon { width: 56px; height: 56px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem; flex-shrink: 0; }
        
        .icon-blue { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8; }
        .icon-green { background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #16a34a; }
        .icon-purple { background: linear-gradient(135deg, #e9d5ff, #d8b4fe); color: #9333ea; }
        .icon-orange { background: linear-gradient(135deg, #ffedd5, #fed7aa); color: #ea580c; }
        .icon-rose { background: linear-gradient(135deg, #ffe4e6, #fbcfe8); color: #e11d48; }
        .icon-cyan { background: linear-gradient(135deg, #cffafe, #a5f3fc); color: #0891b2; }
        .icon-indigo { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5; }
        .icon-amber { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        
        .feature-card h3 { font-size: 1.25rem; font-weight: 600; color: #0f172a; margin-bottom: 0.5rem; }
        .feature-card p { color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1; }
        
        .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 500; font-size: 0.95rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
        .btn-primary { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; }
        .btn-primary:hover { background: #1e40af; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }
        
        /* Three-dots dropdown */
        .dropdown { position: relative; display: inline-block; }
        .dropdown-toggle { background: transparent; border: none; color: #64748b; font-size: 1.5rem; cursor: pointer; padding: 0.5rem; border-radius: 8px; transition: background 0.2s; }
        .dropdown-toggle:hover { background: #f1f5f9; color: #0f172a; }
        .dropdown-menu { display: none; position: absolute; right: 0; top: 100%; background: white; min-width: 240px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 12px; border: 1px solid #e2e8f0; padding: 0.5rem 0; z-index: 100; margin-top: 0.5rem; }
        .dropdown-menu.show { display: block; animation: fadeIn 0.2s ease; }
        .dropdown-item { display: flex; align-items: center; gap: 12px; padding: 10px 16px; color: #334155; text-decoration: none; font-size: 0.9rem; transition: background 0.2s; }
        .dropdown-item:hover { background: #f8fafc; color: #2563eb; }
        .dropdown-item i { width: 16px; color: #64748b; }
        .dropdown-divider { height: 1px; background: #e2e8f0; margin: 0.5rem 0; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    @include('staff.partials.sidebar')

    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Admission Suite'])
        
        <div class="content-area">
            <div class="admission-container">
                <!-- Header with dropdown menu -->
                <div class="header">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h1><i class="fas fa-clipboard-check" style="color: #2563eb; margin-right: 12px;"></i>Admission Suite</h1>
                            <p>Comprehensive tools for managing student admissions, documents, and communications</p>
                        </div>
                        <!-- Three-dot dropdown menu -->
                        <div class="dropdown">
                            <button class="dropdown-toggle" id="menuBtn" onclick="toggleMenu()">
                                &#x22EE; <!-- vertical ellipsis (three dashes) -->
                            </button>
                            <div class="dropdown-menu" id="menuDropdown">
                                <a href="{{ route('staff.dashboard') }}" class="dropdown-item">
                                    <i class="fas fa-home"></i> Dashboard
                                </a>
                                <a href="{{ route('staff.registrations') }}" class="dropdown-item">
                                    <i class="fas fa-users-cog"></i> Registrations
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ route('staff.dashboard') }}#analytics" class="dropdown-item">
                                    <i class="fas fa-chart-line"></i> Reporting & Analytics
                                </a>
                                <a href="{{ route('staff.registrations') }}?status=pending" class="dropdown-item">
                                    <i class="fas fa-clipboard-check"></i> Evaluation Panel
                                </a>
                                <a href="#" class="dropdown-item">
                                    <i class="fas fa-check-double"></i> Document Verification
                                </a>
                                <a href="{{ route('staff.secretary.students') }}" class="dropdown-item">
                                    <i class="fas fa-id-card"></i> Enrollment Tracking
                                </a>
                                <a href="{{ route('staff.secretary.notifications') }}" class="dropdown-item">
                                    <i class="fas fa-comments"></i> Communication Hub
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ route('staff.secretary.dashboard') }}" class="dropdown-item">
                                    <i class="fas fa-tachometer-alt"></i> Secretary Office
                                </a>
                                <a href="{{ route('staff.registrations') }}" class="dropdown-item">
                                    <i class="fas fa-user-check"></i> Admission Office
                                </a>
                                <a href="{{ route('home') }}" target="_blank" class="dropdown-item">
                                    <i class="fas fa-external-link-alt"></i> View Public Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="stats-row">
                    <span class="stat-badge">Total Applications: <strong>{{ $stats['totalApplications'] ?? 0 }}</strong></span>
                    <span class="stat-badge">Pending Review: <strong>{{ $stats['pendingApplications'] ?? 0 }}</strong></span>
                    <span class="stat-badge">Enrolled Today: <strong>{{ $stats['enrolledToday'] ?? 0 }}</strong></span>
                    <span class="stat-badge">Unverified Documents: <strong>{{ $documentStats['unverifiedDocuments'] ?? 0 }}</strong></span>
                </div>

                <!-- Feature Cards Grid -->
                <div class="grid">
                    <!-- Reporting & Analytics -->
                    <div class="feature-card">
                        <div class="card-icon icon-blue">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Reporting & Analytics</h3>
                        <p>View comprehensive admission statistics, trends, enrollment data, and generate detailed reports for decision-making.</p>
                        <a href="{{ route('staff.dashboard') }}#analytics" class="btn btn-primary">
                            <i class="fas fa-chart-bar"></i> Open Analytics
                        </a>
                    </div>

                    <!-- Evaluation Panel -->
                    <div class="feature-card">
                        <div class="card-icon icon-green">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h3>Evaluation Panel</h3>
                        <p>Review and evaluate student applications. Accept or reject candidates with detailed reasoning and track admission status.</p>
                        <a href="{{ route('staff.registrations') }}?status=pending" class="btn btn-primary">
                            <i class="fas fa-tasks"></i> Review Applications
                        </a>
                    </div>

                    <!-- Document Verification -->
                    <div class="feature-card">
                        <div class="card-icon icon-purple">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <h3>Document Verification</h3>
                        <p>Verify student submitted documents, mark them as approved or rejected, and request missing documentation.</p>
                        <a href="{{ route('staff.secretary.documents') }}" class="btn btn-secondary">
                            <i class="fas fa-folder-check"></i> Manage Documents
                        </a>
                    </div>

                    <!-- Enrollment Tracking -->
                    <div class="feature-card">
                        <div class="card-icon icon-orange">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h3>Enrollment Tracking</h3>
                        <p>Monitor student enrollment progress, track completed admissions, and manage student profiles throughout their journey.</p>
                        <a href="{{ route('staff.secretary.students') }}" class="btn btn-primary">
                            <i class="fas fa-users"></i> Track Students
                        </a>
                    </div>

                    <!-- Communication Hub -->
                    <div class="feature-card">
                        <div class="card-icon icon-rose">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3>Communication Hub</h3>
                        <p>Send announcements, manage bulk messaging, and communicate with applicants and enrolled students efficiently.</p>
                        <a href="{{ route('staff.secretary.notifications') }}" class="btn btn-secondary">
                            <i class="fas fa-bullhorn"></i> Open Communications
                        </a>
                    </div>

                    <!-- Secretary Office (for admin & secretary) -->
                    @if(session('staff_role') == 'secretary' || session('staff_role') == 'admin')
                    <div class="feature-card">
                        <div class="card-icon icon-cyan">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h3>Secretary Office</h3>
                        <p>Access full administrative tools for student records management, appointments, requests, and reporting.</p>
                        <a href="{{ route('staff.secretary.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-briefcase"></i> Go to Secretary Office
                        </a>
                    </div>
                    @endif

                    <!-- Bursar Office (for admin & bursar) -->
                    @if(session('staff_role') == 'bursar' || session('staff_role') == 'admin')
                    <div class="feature-card">
                        <div class="card-icon icon-indigo">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h3>Bursar Office</h3>
                        <p>Manage student invoices, process payments, generate receipts, and handle all financial transactions.</p>
                        <a href="{{ route('staff.bursar.invoices') }}" class="btn btn-primary">
                            <i class="fas fa-calculator"></i> Manage Invoices
                        </a>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="feature-card">
                        <div class="card-icon icon-amber">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3>Quick Actions</h3>
                        <p>Common tasks: Create student record, generate report, upload announcement, schedule appointment, process request.</p>
                        <a href="{{ route('staff.secretary.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-magic"></i> Quick Tasks
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('menuDropdown');
            menu.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const btn = document.getElementById('menuBtn');
            const menu = document.getElementById('menuDropdown');
            if (!btn.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.remove('show');
            }
        });
    </script>
</body>
</html>
